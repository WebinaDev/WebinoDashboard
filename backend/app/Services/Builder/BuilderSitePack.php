<?php

namespace App\Services\Builder;

use App\Models\BuilderTemplate;
use App\Models\CmsPage;
use App\Models\Tenant;
use App\Services\Tenant\TenantResolver;
use App\Support\BuilderWidgetAliases;
use App\Support\StatusTrash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * One-shot JSON pack for builder pages and theme templates (header/footer slots).
 * Upserts by tenant + slug (pages) or tenant + kind + slug (templates).
 */
class BuilderSitePack
{
    public const FORMAT = 'webino-site-pages';

    public const VERSION = 1;

    /**
     * @param  array<string, mixed>  $payload
     * @return array{tenant: Tenant, pages: list<array<string, mixed>>, templates: list<array<string, mixed>>, publish_all: bool}
     */
    public function parse(array $payload, ?bool $publishAll = null): array
    {
        if (($payload['format'] ?? self::FORMAT) !== self::FORMAT) {
            throw new InvalidArgumentException('unsupported format: expected '.self::FORMAT);
        }

        $pages = $payload['pages'] ?? null;
        $templates = $payload['templates'] ?? null;
        if (! is_array($pages) && ! is_array($templates) && isset($payload['slug'], $payload['document'])) {
            $pages = [$payload];
        }
        $pages = is_array($pages) ? $pages : [];
        $templates = is_array($templates) ? $templates : [];
        if ($pages === [] && $templates === []) {
            throw new InvalidArgumentException('pack has no pages or templates');
        }

        return [
            'site' => isset($payload['site']) && is_string($payload['site']) ? $payload['site'] : null,
            'pages' => array_values($pages),
            'templates' => array_values($templates),
            'publish_all' => $publishAll ?? (bool) ($payload['publish'] ?? false),
        ];
    }

    public function findTenant(string $site): ?Tenant
    {
        $raw = trim($site);
        $raw = (string) preg_replace('#^https?://#i', '', $raw);
        $raw = rtrim($raw, '/');
        $resolver = app(TenantResolver::class);
        $host = $resolver->normalizeHost($raw);

        if ($raw !== '' && ctype_digit($raw)) {
            $byId = Tenant::query()->find((int) $raw);
            if ($byId) {
                return $byId;
            }
        }

        $candidates = array_values(array_unique(array_filter([$raw, $host])));
        $tenant = Tenant::query()
            ->where(function ($q) use ($candidates): void {
                $q->whereIn('slug', $candidates)->orWhereIn('domain', $candidates);
            })
            ->first();
        if ($tenant) {
            return $tenant;
        }

        return $host !== '' ? $resolver->findByHost($host) : null;
    }

    /**
     * @param  array<string, mixed>  $document
     * @return array{document: array<string, mixed>, types: list<string>, unknown: list<string>}
     */
    public function validateDocument(array $document, bool $allowUnknown = false): array
    {
        [$document] = BuilderWidgetAliases::migrate($document);
        if (! is_array($document)) {
            throw new InvalidArgumentException('document must be an object');
        }
        $document = BuilderDocumentRules::normalize($document);
        $types = $this->collectTypes($document);
        $unknown = array_values(array_filter($types, fn (string $type) => ! BuilderWidgetRegistry::isKnown($type)));
        if ($unknown && ! $allowUnknown) {
            throw new InvalidArgumentException('unknown widget types: '.implode(', ', $unknown));
        }

        return ['document' => $document, 'types' => $types, 'unknown' => $unknown];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function import(string $site, array $payload, bool $dryRun = false, bool $allowUnknown = false, ?bool $publishAll = null): array
    {
        $tenant = $this->findTenant($site);
        if (! $tenant) {
            throw new InvalidArgumentException("tenant not found: {$site}");
        }

        $pack = $this->parse($payload, $publishAll);
        if ($pack['site']) {
            $named = $this->findTenant($pack['site']);
            if (! $named || (int) $named->id !== (int) $tenant->id) {
                throw new InvalidArgumentException('pack site "'.$pack['site'].'" does not match '.$site);
            }
        }

        $plan = [];
        foreach ($pack['pages'] as $index => $item) {
            if (! is_array($item)) {
                throw new InvalidArgumentException("pages[{$index}] must be an object");
            }
            $plan[] = $this->planPage($tenant, $item, $pack['publish_all'], $allowUnknown);
        }
        foreach ($pack['templates'] as $index => $item) {
            if (! is_array($item)) {
                throw new InvalidArgumentException("templates[{$index}] must be an object");
            }
            $plan[] = $this->planTemplate($tenant, $item, $pack['publish_all'], $allowUnknown);
        }

        if ($dryRun) {
            return [
                'dry_run' => true,
                'tenant' => $this->tenantMeta($tenant),
                'items' => $plan,
            ];
        }

        $applied = DB::transaction(function () use ($tenant, $plan) {
            $out = [];
            foreach ($plan as $item) {
                $out[] = $item['kind'] === 'page'
                    ? $this->applyPage($tenant, $item)
                    : $this->applyTemplate($tenant, $item);
            }

            return $out;
        });

        return [
            'dry_run' => false,
            'tenant' => $this->tenantMeta($tenant),
            'items' => $applied,
        ];
    }

    /**
     * @param  list<string>|null  $slugs
     * @param  list<string>|null  $kinds
     * @return array<string, mixed>
     */
    public function export(string $site, ?array $slugs = null, ?array $kinds = null): array
    {
        $tenant = $this->findTenant($site);
        if (! $tenant) {
            throw new InvalidArgumentException("tenant not found: {$site}");
        }

        $pagesQuery = CmsPage::query()->where('tenant_id', $tenant->id)->orderBy('slug');
        if ($slugs) {
            $pagesQuery->whereIn('slug', $slugs);
        } elseif ($kinds && ! $slugs) {
            $pagesQuery->whereRaw('1 = 0');
        }

        $templatesQuery = BuilderTemplate::query()->where('tenant_id', $tenant->id)->orderBy('kind')->orderBy('slug');
        if ($kinds) {
            $templatesQuery->whereIn('kind', $kinds);
        } elseif ($slugs && ! $kinds) {
            $templatesQuery->whereRaw('1 = 0');
        }

        $pages = $pagesQuery->get()->map(fn (CmsPage $page) => [
            'slug' => $page->slug,
            'title' => $page->title,
            'seo' => $page->seo,
            'publish' => (bool) $page->published,
            'document' => $page->builder_draft ?? $page->builder_published ?? ['version' => 1, 'sections' => []],
        ])->values()->all();

        $templates = $templatesQuery->get()->map(fn (BuilderTemplate $row) => [
            'kind' => $row->kind,
            'slug' => $row->slug ?: $row->kind,
            'title' => $row->title,
            'is_default' => (bool) $row->is_default,
            'priority' => (int) $row->priority,
            'conditions' => $row->conditions,
            'publish' => is_array($row->published),
            'document' => $row->draft ?? $row->published ?? ['version' => 1, 'sections' => []],
        ])->values()->all();

        return [
            'format' => self::FORMAT,
            'version' => self::VERSION,
            'exported_at' => now()->toIso8601String(),
            'site' => $tenant->slug ?: $tenant->domain,
            'pages' => $pages,
            'templates' => $templates,
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function planPage(Tenant $tenant, array $item, bool $publishAll, bool $allowUnknown): array
    {
        $slug = $this->pageSlug($item['slug'] ?? null, (string) ($item['title'] ?? ''));
        if ($slug === '') {
            throw new InvalidArgumentException('page slug is required');
        }
        $title = trim((string) ($item['title'] ?? ''));
        $document = is_array($item['document'] ?? null) ? $item['document'] : null;
        if ($document === null) {
            throw new InvalidArgumentException("page {$slug} is missing document");
        }
        $validated = $this->validateDocument($document, $allowUnknown);
        $existing = CmsPage::query()->where('tenant_id', $tenant->id)->where('slug', $slug)->first();
        $publish = $publishAll || (bool) ($item['publish'] ?? false);
        if ($publish && $existing) {
            StatusTrash::guardPublish($existing);
        }

        return [
            'kind' => 'page',
            'action' => $existing ? 'update' : 'create',
            'id' => $existing?->id,
            'slug' => $slug,
            'title' => $title !== '' ? $title : ($existing?->title ?: $slug),
            'seo' => is_array($item['seo'] ?? null) ? $item['seo'] : ($existing?->seo),
            'publish' => $publish,
            'document' => $validated['document'],
            'unknown' => $validated['unknown'],
            'backup' => $existing ? ($existing->builder_draft ?? $existing->builder_published) : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function planTemplate(Tenant $tenant, array $item, bool $publishAll, bool $allowUnknown): array
    {
        $kind = (string) ($item['kind'] ?? '');
        if (! ThemeTemplateKinds::is($kind)) {
            throw new InvalidArgumentException('unknown template kind: '.$kind);
        }
        $slug = $this->templateSlug((string) ($item['slug'] ?? $kind));
        $title = trim((string) ($item['title'] ?? ''));
        $document = is_array($item['document'] ?? null) ? $item['document'] : null;
        if ($document === null) {
            throw new InvalidArgumentException("template {$kind}/{$slug} is missing document");
        }
        $validated = $this->validateDocument($document, $allowUnknown);
        $existing = BuilderTemplate::query()
            ->where('tenant_id', $tenant->id)
            ->where('kind', $kind)
            ->where('slug', $slug)
            ->first();
        // Header/footer "slot": if no slug was given and no row with kind-as-slug exists, use the default of that kind.
        if (! $existing && ! isset($item['slug'])) {
            $existing = BuilderTemplate::preferred((int) $tenant->id, $kind);
            if ($existing) {
                $slug = (string) ($existing->slug ?: $kind);
            }
        }
        $publish = $publishAll || (bool) ($item['publish'] ?? false);
        $isDefault = array_key_exists('is_default', $item)
            ? (bool) $item['is_default']
            : ($existing ? (bool) $existing->is_default : true);

        return [
            'kind' => 'template',
            'template_kind' => $kind,
            'action' => $existing ? 'update' : 'create',
            'id' => $existing?->id,
            'slug' => $slug,
            'title' => $title !== '' ? $title : ($existing?->title ?: $kind),
            'is_default' => $isDefault,
            'priority' => isset($item['priority']) ? (int) $item['priority'] : ($existing->priority ?? 0),
            'conditions' => array_key_exists('conditions', $item) ? $item['conditions'] : ($existing?->conditions),
            'publish' => $publish,
            'document' => $validated['document'],
            'unknown' => $validated['unknown'],
            'backup' => $existing ? ($existing->draft ?? $existing->published) : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function applyPage(Tenant $tenant, array $item): array
    {
        $row = $item['id']
            ? CmsPage::query()->where('tenant_id', $tenant->id)->findOrFail($item['id'])
            : new CmsPage(['tenant_id' => $tenant->id, 'slug' => $item['slug'], 'published' => false, 'status' => 'draft']);

        if ($item['backup'] !== null) {
            BuilderRevisions::record('page', $row, is_array($item['backup']) ? $item['backup'] : [], 'import-backup');
        }

        $row->slug = $item['slug'];
        $row->title = $item['title'];
        $row->builder_draft = $item['document'];
        if (is_array($item['seo'])) {
            $row->seo = $item['seo'];
        }
        if ($item['publish']) {
            StatusTrash::guardPublish($row);
            $row->builder_published = $item['document'];
            $row->published = true;
            $row->status = 'published';
        } elseif (! $row->exists) {
            $row->published = false;
            $row->status = 'draft';
        }
        $row->save();

        return $this->summary('page', $item, $row->id);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function applyTemplate(Tenant $tenant, array $item): array
    {
        $row = $item['id']
            ? BuilderTemplate::query()->where('tenant_id', $tenant->id)->findOrFail($item['id'])
            : new BuilderTemplate([
                'tenant_id' => $tenant->id,
                'kind' => $item['template_kind'],
                'slug' => $item['slug'],
                'is_default' => false,
            ]);

        if ($item['backup'] !== null) {
            BuilderRevisions::record('template', $row, is_array($item['backup']) ? $item['backup'] : [], 'import-backup');
        }

        $row->kind = $item['template_kind'];
        $row->slug = $item['slug'];
        $row->title = $item['title'];
        $row->priority = $item['priority'];
        $row->conditions = $item['conditions'];
        $row->draft = $item['document'];
        if ($item['publish']) {
            $row->published = $item['document'];
        }
        $row->save();

        if ($item['is_default']) {
            BuilderTemplate::query()
                ->where('tenant_id', $tenant->id)
                ->where('kind', $row->kind)
                ->where('id', '!=', $row->id)
                ->update(['is_default' => false]);
            if (! $row->is_default) {
                $row->is_default = true;
                $row->save();
            }
        }

        return $this->summary('template', $item, $row->id);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function summary(string $kind, array $item, int $id): array
    {
        $out = [
            'kind' => $kind,
            'action' => $item['action'],
            'id' => $id,
            'slug' => $item['slug'],
            'publish' => $item['publish'],
        ];
        if ($kind === 'template') {
            $out['template_kind'] = $item['template_kind'];
        }
        if ($item['unknown']) {
            $out['unknown'] = $item['unknown'];
        }

        return $out;
    }

    /** @return array{id: int, slug: ?string, domain: ?string} */
    private function tenantMeta(Tenant $tenant): array
    {
        return [
            'id' => (int) $tenant->id,
            'slug' => $tenant->slug,
            'domain' => $tenant->domain,
        ];
    }

    /** @param  array<string, mixed>  $document */
    private function collectTypes(array $document): array
    {
        $types = [];
        $walk = function ($sections) use (&$walk, &$types): void {
            if (! is_array($sections)) {
                return;
            }
            foreach ($sections as $section) {
                if (! is_array($section)) {
                    continue;
                }
                foreach ($section['columns'] ?? [] as $column) {
                    if (! is_array($column)) {
                        continue;
                    }
                    foreach ($column['widgets'] ?? [] as $widget) {
                        if (! is_array($widget)) {
                            continue;
                        }
                        $type = $widget['type'] ?? null;
                        if (is_string($type) && $type !== '') {
                            $types[$type] = true;
                        }
                        if (array_key_exists('children', $widget)) {
                            $walk($widget['children']);
                        }
                    }
                }
            }
        };
        $walk($document['sections'] ?? []);

        return array_keys($types);
    }

    private function pageSlug(?string $slug, string $title): string
    {
        $raw = trim((string) $slug);
        if ($raw === '') {
            $raw = $title;
        }
        $raw = Str::slug($raw, '-');

        return $raw;
    }

    private function templateSlug(string $slug): string
    {
        $base = Str::slug($slug, '-');

        return $base !== '' ? $base : 'template';
    }
}

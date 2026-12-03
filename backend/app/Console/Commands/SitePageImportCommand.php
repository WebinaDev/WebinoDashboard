<?php

namespace App\Console\Commands;

use App\Services\Builder\BuilderSitePack;
use Illuminate\Console\Command;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class SitePageImportCommand extends Command
{
    protected $signature = 'site:page-import
        {site : Tenant id, slug, or domain (must match this container\'s tenant)}
        {file : Path to a webino-site-pages JSON pack}
        {--dry-run : Validate and print the plan without writing}
        {--publish : Publish imported drafts (otherwise honour per-item publish flags)}
        {--allow-unknown : Accept widget types not in the component registry}';

    protected $description = 'Upsert builder pages and header/footer templates from a JSON pack, scoped to one tenant';

    public function handle(BuilderSitePack $pack): int
    {
        $file = (string) $this->argument('file');
        if (! is_readable($file)) {
            $this->error("cannot read {$file}");

            return self::FAILURE;
        }
        $size = filesize($file);
        if ($size === false || $size > 2000000) {
            $this->error('file missing or larger than 2 MB');

            return self::FAILURE;
        }
        $payload = json_decode((string) file_get_contents($file), true);
        if (! is_array($payload)) {
            $this->error('invalid JSON');

            return self::FAILURE;
        }

        try {
            $result = $pack->import(
                (string) $this->argument('site'),
                $payload,
                (bool) $this->option('dry-run'),
                (bool) $this->option('allow-unknown'),
                $this->option('publish') ? true : null,
            );
        } catch (InvalidArgumentException|HttpException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->line(json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return self::SUCCESS;
    }
}

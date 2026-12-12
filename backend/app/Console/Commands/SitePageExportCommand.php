<?php

namespace App\Console\Commands;

use App\Services\Builder\BuilderSitePack;
use Illuminate\Console\Command;
use InvalidArgumentException;

class SitePageExportCommand extends Command
{
    protected $signature = 'site:page-export
        {site : Tenant id, slug, or domain}
        {--slug=* : Export only these page slugs}
        {--kind=* : Export only these template kinds (header, footer, ...)}
        {--file= : Write JSON to this path instead of stdout}';

    protected $description = 'Export builder pages and header/footer templates as a webino-site-pages JSON pack';

    public function handle(BuilderSitePack $pack): int
    {
        $slugs = $this->option('slug');
        $kinds = $this->option('kind');
        $slugs = is_array($slugs) && $slugs !== [] ? array_map('strval', $slugs) : null;
        $kinds = is_array($kinds) && $kinds !== [] ? array_map('strval', $kinds) : null;

        try {
            $payload = $pack->export((string) $this->argument('site'), $slugs, $kinds);
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            $this->error('failed to encode JSON');

            return self::FAILURE;
        }

        $file = $this->option('file');
        if (is_string($file) && $file !== '') {
            if (file_put_contents($file, $json."\n") === false) {
                $this->error("cannot write {$file}");

                return self::FAILURE;
            }
            $this->info($file);

            return self::SUCCESS;
        }

        $this->output->write($json."\n");

        return self::SUCCESS;
    }
}

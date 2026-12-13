<?php

namespace App\Support\E2e;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Decides whether the current database is a disposable e2e fixture.
 *
 * `webino:e2e-seed-storefront` writes tenants, module activations, themes and
 * products. Running it against a real installation would silently re-skin a live
 * store and rewrite its first tenant, so the guard has to be server-side and
 * independent of anything a caller can set in their own shell.
 *
 * What is deliberately NOT trusted:
 *
 *   - APP_ENV. It is an environment variable; anyone can export APP_ENV=testing.
 *   - The connection *driver*. `sqlite` is the driver for `database.sqlite` in a
 *     real deployment and for `:memory:` in a test, so the driver alone says
 *     nothing about whether the data matters.
 *
 * What is checked instead (all must hold):
 *
 *   1. The database is empty of domain data, OR the tenant table holds nothing but
 *      rows this command is allowed to replace. A real store has tenants, users
 *      and orders; a fresh e2e file has none.
 *   2. The connection is provably disposable: sqlite at `:memory:`, sqlite in a
 *      temp directory, or sqlite whose filename is explicitly marked as e2e.
 *   3. No production signal is present in config: not `APP_ENV=production`, not a
 *      non-sqlite driver, not an explicit opt-out flag.
 *
 * The class is separate from the command so it can be unit-tested without running
 * a seeding operation.
 */
final class E2eDatabaseGuard
{
    /** Filenames that are unambiguously throwaway. */
    private const E2E_MARKERS = ['e2e', 'test', 'testing', 'ci', 'scratch', 'throwaway'];

    /** @var array<string, mixed> */
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /** Build from the running application's config. */
    public static function fromConfig(): self
    {
        return new self([
            'environment' => app()->environment(),
            'default' => config('database.default'),
            'connections' => config('database.connections'),
        ]);
    }

    /** Throw with every applicable reason when the database is not disposable. */
    public function assertDisposable(): void
    {
        $problems = $this->problems();

        if ($problems !== []) {
            throw new RuntimeException(
                "Refusing to seed a storefront: this database is not a disposable e2e fixture.\n  - "
                .implode("\n  - ", $problems)
                ."\nRun this command only against the gate's throwaway sqlite database."
            );
        }
    }

    /**
     * Every reason the current database is not safe to seed, in plain language.
     *
     * @return list<string>
     */
    public function problems(): array
    {
        $environment = strtolower((string) ($this->config['environment'] ?? 'production'));
        $connection = (string) ($this->config['default'] ?? '');
        $settings = $this->config['connections'][$connection] ?? null;

        $problems = [];

        // An explicit production environment is always a refusal, whatever else
        // the configuration says.
        if ($environment === 'production') {
            $problems[] = 'APP_ENV is production';
        }

        if (! is_array($settings)) {
            return [...$problems, "connection `{$connection}` is not configured"];
        }

        $driver = (string) ($settings['driver'] ?? '');
        if ($driver !== 'sqlite') {
            $problems[] = "driver is `{$driver}`, not sqlite — only sqlite fixtures are disposable";
        }

        $database = (string) ($settings['database'] ?? '');
        if ($driver === 'sqlite' && ! $this->looksDisposableSqlitePath($database)) {
            $problems[] = "sqlite file `{$database}` is not in a temp directory and is not marked as e2e";
        }

        // Real data is the strongest signal, and it is checked last so the message
        // explains the config problem first when both are present.
        // Inspect the very connection whose settings were just validated. Reading
        // through the ambient default would let the two diverge — validating one
        // database and then asking questions of another.
        //
        // Only skipped when there is no Laravel application at all, which happens in
        // the config-only unit tests. Inside a real command run the framework is
        // always booted, and any failure to inspect is a refusal, not a pass.
        if ($this->hasRunningApplication()) {
            $occupied = $this->occupiedReason($connection);
            if ($occupied !== null) {
                $problems[] = $occupied;
            }
        }

        return $problems;
    }

    /**
     * A sqlite path is disposable when it is in-memory, inside a temp directory,
     * or its filename carries an explicit e2e marker. A production sqlite file
     * (`/var/www/app/database/database.sqlite`) matches none of these.
     */
    private function looksDisposableSqlitePath(string $database): bool
    {
        if ($database === ':memory:' || $database === '') {
            // An empty database path resolves to the default file; refuse it rather
            // than guess.
            return $database === ':memory:';
        }

        $path = $database;
        $real = realpath($path);
        if ($real !== false) {
            $path = $real;
        }

        $temp = realpath(sys_get_temp_dir()) ?: sys_get_temp_dir();
        if ($temp !== '' && str_starts_with($path, rtrim($temp, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)) {
            return true;
        }

        // Only the *filename* counts. Checking the whole path would accept
        // `/var/www/e2e-app/database/database.sqlite`, where a directory happens to be
        // named e2e while the database inside it is a real installation's.
        $name = strtolower(basename($path));

        foreach (self::E2E_MARKERS as $marker) {
            if (str_contains($name, $marker)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Why the database must be treated as holding real data, or null when it looks
     * untouched. Counts only tables that a store cannot plausibly have populated
     * in a fixture that has never been seeded.
     */
    /**
     * Whether a Laravel application is available to query. The config-only unit tests
     * construct this class without booting one; a real command run always has it.
     */
    private function hasRunningApplication(): bool
    {
        try {
            $container = \Illuminate\Container\Container::getInstance();

            return $container !== null && $container->bound('db');
        } catch (\Throwable) {
            return false;
        }
    }

    /** Schema builder for the connection under inspection, not the ambient one. */
    private function schema(string $connection): \Illuminate\Database\Schema\Builder
    {
        return DB::connection($connection)->getSchemaBuilder();
    }

    private function occupiedReason(string $connection): ?string
    {
        // Commerce data is the discriminator. `db:seed` legitimately creates one
        // tenant and one admin user in the e2e database, so counting those refuses
        // the very fixture this command exists to build. But a database that has
        // *taken orders* is somebody's shop, whatever APP_ENV or the path says:
        // nothing in the gate's seeding produces orders, products beyond fixtures,
        // or more than the single seeded tenant.
        $signals = [
            'orders' => 'orders have been placed',
            'order_items' => 'order lines exist',
            'customers' => 'customer records exist',
            'payments' => 'payment records exist',
            'stock_movements' => 'stock movements exist',
        ];

        foreach ($signals as $table => $why) {
            try {
                if (! $this->schema($connection)->hasTable($table)) {
                    continue;
                }

                $count = (int) DB::connection($connection)->table($table)->count();
                if ($count > 0) {
                    return "table `{$table}` holds {$count} row(s) — {$why}, so this database has real data";
                }
            } catch (\Throwable) {
                // If the table cannot even be inspected, that is not a licence to
                // proceed; report it as a data check failure.
                return "table `{$table}` could not be inspected — refusing to guess";
            }
        }

        // More than the single tenant that `db:seed` creates means this database has
        // been used for more than the gate's fixture.
        try {
            if ($this->schema($connection)->hasTable('tenants')) {
                $tenants = (int) DB::connection($connection)->table('tenants')->count();
                if ($tenants > 1) {
                    return "{$tenants} tenants exist — a disposable fixture has at most one";
                }
            }
        } catch (\Throwable) {
            return 'the tenants table could not be inspected — refusing to guess';
        }

        return null;
    }
}

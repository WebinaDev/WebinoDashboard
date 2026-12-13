<?php

namespace Tests\Unit;

use App\Support\E2e\E2eDatabaseGuard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * The guard is what stops `webino:e2e-seed-storefront` from re-skinning a live
 * store, so it is tested against the configurations that would actually occur —
 * including the ones that look safe but are not.
 *
 * These run without a database connection: the populated-database case is covered
 * by E2eSeedStorefrontGuardTest, which can boot one.
 */
class E2eDatabaseGuardTest extends TestCase
{
    /**
     * @param  array<string, mixed>  $config
     * @return list<string>
     */
    private function problems(array $config): array
    {
        $base = [
            'environment' => 'local',
            'default' => 'sqlite',
            'connections' => [
                'sqlite' => ['driver' => 'sqlite', 'database' => '/tmp/ci-e2e.sqlite'],
            ],
        ];

        return (new E2eDatabaseGuard(array_replace_recursive($base, $config)))->problems();
    }

    public function test_accepts_a_marked_sqlite_file(): void
    {
        $this->assertSame([], $this->problems([]));
    }

    public function test_accepts_an_in_memory_database(): void
    {
        $this->assertSame([], $this->problems([
            'connections' => ['sqlite' => ['database' => ':memory:']],
        ]));
    }

    public function test_accepts_a_sqlite_file_in_the_temp_directory(): void
    {
        $path = sys_get_temp_dir().'/storefront-'.getmypid().'.sqlite';
        $this->assertSame([], $this->problems([
            'connections' => ['sqlite' => ['database' => $path]],
        ]));
    }

    public function test_refuses_production_environment(): void
    {
        $problems = $this->problems(['environment' => 'production']);

        $this->assertNotEmpty($problems);
        $this->assertStringContainsString('production', implode("\n", $problems));
    }

    public function test_refuses_mysql_even_when_the_environment_looks_safe(): void
    {
        $problems = $this->problems([
            'environment' => 'testing',
            'default' => 'mysql',
            'connections' => ['mysql' => ['driver' => 'mysql', 'database' => 'shop']],
        ]);

        $this->assertNotEmpty($problems);
        $this->assertStringContainsString('not sqlite', implode("\n", $problems));
    }

    /**
     * The regression that matters: `driver === 'sqlite'` used to be enough on its
     * own, so a real installation on sqlite was considered disposable.
     */
    public function test_refuses_a_real_sqlite_installation(): void
    {
        $problems = $this->problems([
            'connections' => ['sqlite' => ['database' => '/var/www/webino/database/database.sqlite']],
        ]);

        $this->assertNotEmpty($problems);
        $this->assertStringContainsString('not marked as e2e', implode("\n", $problems));
    }

    /**
     * A directory named e2e must not bless the database inside it. The path check
     * looks at the filename only.
     */
    public function test_refuses_when_only_a_parent_directory_is_marked(): void
    {
        $problems = $this->problems([
            'connections' => ['sqlite' => ['database' => '/var/www/e2e-app/database/database.sqlite']],
        ]);

        $this->assertNotEmpty($problems, 'a marked parent directory must not make a database disposable');
        $this->assertStringContainsString('not marked as e2e', implode("\n", $problems));
    }

    public function test_refuses_an_empty_database_path(): void
    {
        $problems = $this->problems([
            'connections' => ['sqlite' => ['database' => '']],
        ]);

        $this->assertNotEmpty($problems);
    }

    public function test_refuses_an_unconfigured_connection(): void
    {
        $problems = $this->problems(['default' => 'pgsql']);

        $this->assertNotEmpty($problems);
        $this->assertStringContainsString('not configured', implode("\n", $problems));
    }

    public function test_assert_disposable_throws_with_every_reason(): void
    {
        $guard = new E2eDatabaseGuard([
            'environment' => 'production',
            'default' => 'mysql',
            'connections' => ['mysql' => ['driver' => 'mysql', 'database' => 'shop']],
        ]);

        try {
            $guard->assertDisposable();
            $this->fail('the guard allowed a production mysql database');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('production', $e->getMessage());
            $this->assertStringContainsString('not sqlite', $e->getMessage());
        }
    }

    /** @return array<string, array{0: string}> */
    public static function markedNames(): array
    {
        return [
            'e2e' => ['/tmp/db/e2e.sqlite'],
            'test' => ['/tmp/db/test-database.sqlite'],
            'ci' => ['/tmp/db/ci.sqlite'],
        ];
    }

    #[DataProvider('markedNames')]
    public function test_accepts_explicitly_marked_filenames(string $path): void
    {
        $this->assertSame([], $this->problems([
            'connections' => ['sqlite' => ['database' => $path]],
        ]));
    }
}

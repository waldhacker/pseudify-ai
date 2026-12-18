<?php

declare(strict_types=1);

namespace Waldhacker\Pseudify\Core\Tests\Unit\Gui;

use PHPUnit\Framework\TestCase;
use Waldhacker\Pseudify\Core\Gui\PseudonymizeProcessOptions;

/**
 * Contract (B1): GUI pseudonymize CLI suffix must omit --parallel/--concurrency on SQLite.
 */
class PseudonymizeProcessOptionsTest extends TestCase
{
    public function testSqlitePlatformSuffixOmitsParallelAndConcurrency(): void
    {
        $suffix = PseudonymizeProcessOptions::cliSuffix('Doctrine\DBAL\Platforms\SQLitePlatform');

        $this->assertStringContainsString('-v', $suffix);
        $this->assertStringNotContainsString('--parallel', $suffix);
        $this->assertStringNotContainsString('--concurrency', $suffix);
    }

    public function testSqliteSubstringIsDetectedCaseInsensitively(): void
    {
        $suffix = PseudonymizeProcessOptions::cliSuffix('Acme\Driver\SQLITECustomPlatform');

        $this->assertStringContainsString('-v', $suffix);
        $this->assertStringNotContainsString('--parallel', $suffix);
        $this->assertStringNotContainsString('--concurrency', $suffix);
    }

    public function testMysqlPlatformSuffixKeepsParallelConcurrency(): void
    {
        $suffix = PseudonymizeProcessOptions::cliSuffix('Doctrine\DBAL\Platforms\MySQLPlatform');

        $this->assertSame('-v --parallel --concurrency 100', $suffix);
    }
}

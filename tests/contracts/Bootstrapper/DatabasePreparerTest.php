<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

namespace Ibexa\Tests\Contracts\Test\Core\Bootstrapper;

use Doctrine\DBAL\Connection;
use Ibexa\Contracts\Test\Core\Bootstrapper\DatabasePreparer;
use PHPUnit\Framework\Attributes\BackupGlobals;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpKernel\KernelInterface;

#[CoversClass(DatabasePreparer::class)]
#[BackupGlobals(true)]
final class DatabasePreparerTest extends TestCase
{
    public function testOracleUserIsEmptiedAndNotRecreated(): void
    {
        $_ENV['DATABASE_URL'] = 'oci8://user:password@127.0.0.1:1521/FREEPDB1';

        $connection = $this->createMock(Connection::class);
        $connection
            ->expects(self::once())
            ->method('executeStatement')
            ->with(self::stringContains('DROP TABLE'))
            ->willReturn(0);

        $container = new Container();
        $container->set('database_connection', $connection);

        // the kernel has no doctrine:database:* commands, so running one of them would fail
        $kernel = $this->createStub(KernelInterface::class);
        $kernel->method('getContainer')->willReturn($container);

        (new DatabasePreparer())->prepareDatabase($kernel, false);
    }
}

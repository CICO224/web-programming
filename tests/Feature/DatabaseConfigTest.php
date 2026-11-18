<?php

namespace Tests\Feature;

use Tests\Concerns\FakesEnvironment;
use Tests\TestCase;

class DatabaseConfigTest extends TestCase
{
    use FakesEnvironment;

    protected function setUp(): void
    {
        parent::setUp();

        if (! extension_loaded('pdo_mysql')) {
            $this->markTestSkipped('pdo_mysql is not loaded.');
        }
    }

    public function test_mysql_ssl_ca_option_uses_the_current_constant_without_deprecation_notices(): void
    {
        $deprecations = [];
        set_error_handler(function (int $errno, string $message) use (&$deprecations) {
            $deprecations[] = $message;

            return true;
        }, E_DEPRECATED | E_USER_DEPRECATED);

        try {
            $config = $this->configFileWithEnv('database', ['MYSQL_ATTR_SSL_CA' => '/etc/ssl/certs/ca.pem']);
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $deprecations);

        $expectedKey = defined('Pdo\Mysql::ATTR_SSL_CA') ? \Pdo\Mysql::ATTR_SSL_CA : \PDO::MYSQL_ATTR_SSL_CA;

        foreach (['mysql', 'mariadb'] as $connection) {
            $this->assertSame([$expectedKey => '/etc/ssl/certs/ca.pem'], $config['connections'][$connection]['options']);
        }
    }

    public function test_mysql_options_are_empty_without_an_ssl_ca(): void
    {
        $config = $this->configFileWithEnv('database', ['MYSQL_ATTR_SSL_CA' => null]);

        $this->assertSame([], $config['connections']['mysql']['options']);
    }
}

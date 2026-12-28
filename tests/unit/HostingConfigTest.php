<?php

use CodeIgniter\Test\CIUnitTestCase;
use Config\App;
use Config\Database;

/**
 * @internal
 */
final class HostingConfigTest extends CIUnitTestCase
{
    public function testHostingEnvironmentConfiguresMySqlAndBaseUrl(): void
    {
        $values = [
            'database.default.hostname' => 'db.example.test',
            'database.default.database' => 'sipinjam_test',
            'database.default.username' => 'sipinjam_user',
            'database.default.password' => 'test-password',
            'database.default.DBDriver' => 'MySQLi',
            'database.default.port' => '3307',
            'app.baseURL' => 'https://sipinjam.example.test',
        ];
        $original = [];

        foreach ($values as $key => $value) {
            $original[$key] = $_ENV[$key] ?? null;
            $_ENV[$key] = $value;
        }

        try {
            $database = new Database();
            $app = new App();

            $this->assertSame('MySQLi', $database->default['DBDriver']);
            $this->assertSame('db.example.test', $database->default['hostname']);
            $this->assertSame('sipinjam_test', $database->default['database']);
            $this->assertSame('sipinjam_user', $database->default['username']);
            $this->assertSame(3307, $database->default['port']);
            $this->assertSame('https://sipinjam.example.test/', $app->baseURL);
        } finally {
            foreach ($original as $key => $value) {
                if ($value === null) {
                    unset($_ENV[$key]);
                } else {
                    $_ENV[$key] = $value;
                }
            }
        }
    }
}

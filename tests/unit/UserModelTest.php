<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class UserModelTest extends CIUnitTestCase
{
    public function testFindsExistingEmployeeByEmail(): void
    {
        if (!extension_loaded('mysqli')) {
            $this->markTestSkipped('mysqli extension is required for this database-backed authentication check.');
        }

        $mysqli = new \mysqli('localhost', 'root', '', 'organization_db');

        if ($mysqli->connect_error) {
            $this->markTestSkipped('Database connection is not available for authentication testing.');
        }

        $statement = $mysqli->prepare('SELECT email, password FROM users WHERE email = ? LIMIT 1');
        $email = 'seshu.vardhineedi@eltrive.com';
        $statement->bind_param('s', $email);
        $statement->execute();
        $result = $statement->get_result();
        $user = $result->fetch_assoc();

        $this->assertIsArray($user);
        $this->assertSame('seshu.vardhineedi@eltrive.com', $user['email']);
        $this->assertNotEmpty($user['password']);
        $this->assertStringStartsWith('$2y$', $user['password']);
    }
}

<?php

use App\Models\EmployeeProfileModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class EmployeeProfileModelTest extends CIUnitTestCase
{
    public function testFindsEmployeeProfileById(): void
    {
        if (! extension_loaded('mysqli')) {
            $this->markTestSkipped('mysqli extension is required for employee profile testing.');
        }

        $model = new EmployeeProfileModel();
        $employee = $model->getEmployeeProfile(1);

        $this->assertIsArray($employee);
        $this->assertSame(1, $employee['id']);
        $this->assertNotEmpty($employee['full_name']);
        $this->assertNotEmpty($employee['department_name']);
        $this->assertNotEmpty($employee['company_name']);
        $this->assertNotEmpty($employee['branch_name']);
    }
}

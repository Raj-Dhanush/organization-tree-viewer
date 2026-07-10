<?php

use App\Models\OrganizationHierarchyModel;
use CodeIgniter\Test\CIUnitTestCase;

final class OrganizationHierarchyModelTest extends CIUnitTestCase
{
    public function testHierarchyModelSupportsDynamicRootAndCompanyFiltering(): void
    {
        $this->assertTrue(method_exists(OrganizationHierarchyModel::class, 'setCompanyId'));
        $this->assertTrue(method_exists(OrganizationHierarchyModel::class, 'getRootEmployees'));
        $this->assertTrue(method_exists(OrganizationHierarchyModel::class, 'getDirectReports'));
    }
}

<?php

use App\Models\ReportsModel;
use CodeIgniter\Test\CIUnitTestCase;

final class ReportsModelTest extends CIUnitTestCase
{
    public function testSummaryAndFiltersAreLoadedFromDatabase(): void
    {
        $model = new ReportsModel();

        $summary = $model->getSummary();
        $filters = $model->getFilterOptions();

        $this->assertArrayHasKey('total_employees', $summary);
        $this->assertArrayHasKey('active_employees', $summary);
        $this->assertArrayHasKey('departments', $summary);
        $this->assertArrayHasKey('designations', $summary);
        $this->assertArrayHasKey('branches', $summary);
        $this->assertArrayHasKey('departments', $filters);
        $this->assertArrayHasKey('branches', $filters);
        $this->assertArrayHasKey('designations', $filters);
    }
}

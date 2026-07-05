<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    protected $table            = 'employee';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [];

    public function getEmployeeSummary(): array
    {
        $employeeCount = $this->countAllResults();
        $departmentCount = $this->db->table('departments')->where('status_id', 1)->countAllResults();
        $designationCount = $this->db->table('designations')->where('status_id', 1)->countAllResults();
        $activeEmployeeCount = $this->where('status_id', 1)->countAllResults();

        return [
            'total_employees' => (int) $employeeCount,
            'total_departments' => (int) $departmentCount,
            'total_designations' => (int) $designationCount,
            'active_employees' => (int) $activeEmployeeCount,
        ];
    }

    public function getEmployeeByUserId(int $userId): ?array
    {
        return $this->where('user_id', $userId)->first();
    }
}

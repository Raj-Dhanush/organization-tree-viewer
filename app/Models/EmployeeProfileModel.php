<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeProfileModel extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [];

    public function getEmployeeProfile(int $employeeId): ?array
    {
        $builder = $this->db->table('employee e');
        $builder->select('e.id, e.employee_code, e.first_name, e.last_name, e.email, e.contact_number, e.upload_photo, e.employment_status, e.doj, e.company_id, e.branch_id, e.department_id, e.designation_id, e.reporting_manager_id, c.company_name, b.branch_name, d.department_name, ds.designation_name, m.first_name as manager_first_name, m.last_name as manager_last_name');
        $builder->join('companies c', 'c.id = e.company_id', 'left');
        $builder->join('branches b', 'b.id = e.branch_id', 'left');
        $builder->join('departments d', 'd.id = e.department_id', 'left');
        $builder->join('designations ds', 'ds.id = e.designation_id', 'left');
        $builder->join('employee m', 'm.id = e.reporting_manager_id', 'left');
        $builder->where('e.id', $employeeId);
        $builder->where('e.deleted_at', null);

        $row = $builder->get()->getRowArray();

        if (empty($row)) {
            return null;
        }

        $row['full_name'] = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?: 'Unknown Employee';
        $row['manager_full_name'] = trim(($row['manager_first_name'] ?? '') . ' ' . ($row['manager_last_name'] ?? '')) ?: '—';
        $row['avatar_initials'] = $this->getInitials($row['full_name']);

        return $row;
    }

    private function getInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];

        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1));
        }

        return strtoupper(substr($name, 0, 2));
    }
}

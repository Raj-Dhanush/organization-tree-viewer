<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeDirectoryModel extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [];

    public function getEmployees(array $filters = [], int $page = 1, int $perPage = 15): array
    {
        $builder = $this->db->table('employee e');
        $builder->select('e.id, e.employee_code, e.first_name, e.last_name, e.email, e.employment_status, e.status_id, e.reporting_manager_id, d.department_name, ds.designation_name, u.first_name as manager_first_name, u.last_name as manager_last_name');
        $builder->join('departments d', 'd.id = e.department_id', 'left');
        $builder->join('designations ds', 'ds.id = e.designation_id', 'left');
        $builder->join('users u', 'u.id = e.reporting_manager_id', 'left');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $builder->groupStart()
                ->like('e.employee_code', $search)
                ->orLike('CONCAT(e.first_name, " ", e.last_name)', $search)
                ->orLike('e.email', $search)
                ->groupEnd();
        }

        if (!empty($filters['department'])) {
            $builder->where('e.department_id', $filters['department']);
        }

        if (!empty($filters['designation'])) {
            $builder->where('e.designation_id', $filters['designation']);
        }

        if (!empty($filters['employment_status'])) {
            $builder->where('e.employment_status', $filters['employment_status']);
        }

        $sortBy = $filters['sort_by'] ?? 'employee_code';
        $sortDirection = $filters['sort_direction'] ?? 'asc';
        $builder->orderBy($sortBy === 'name' ? 'e.first_name' : 'e.employee_code', $sortDirection);

        $total = $builder->countAllResults(false);
        $builder->limit($perPage, ($page - 1) * $perPage);
        $rows = $builder->get()->getResultArray();

        return [
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public function getFilterOptions(): array
    {
        return [
            'departments' => $this->db->table('departments')->select('id, department_name')->where('status_id', 1)->orderBy('department_name', 'asc')->get()->getResultArray(),
            'designations' => $this->db->table('designations')->select('id, designation_name')->where('status_id', 1)->orderBy('designation_name', 'asc')->get()->getResultArray(),
        ];
    }
}

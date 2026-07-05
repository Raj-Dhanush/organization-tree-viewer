<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportsModel extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [];

    public function getSummary(): array
    {
        $employeeTable = $this->db->table('employee');
        $employees = $employeeTable->select('COUNT(*) as total_employees')->get()->getRowArray();
        $activeEmployees = $employeeTable->select('COUNT(*) as active_employees')->where('status_id', '1')->get()->getRowArray();
        $departments = $this->db->table('departments')->select('COUNT(*) as total')->where('status_id', 1)->get()->getRowArray();
        $designations = $this->db->table('designations')->select('COUNT(*) as total')->where('status_id', 1)->get()->getRowArray();
        $branches = $this->db->table('branches')->select('COUNT(*) as total')->where('status_id', 1)->get()->getRowArray();

        return [
            'total_employees' => (int) ($employees['total_employees'] ?? 0),
            'active_employees' => (int) ($activeEmployees['active_employees'] ?? 0),
            'departments' => (int) ($departments['total'] ?? 0),
            'designations' => (int) ($designations['total'] ?? 0),
            'branches' => (int) ($branches['total'] ?? 0),
        ];
    }

    public function getFilterOptions(): array
    {
        return [
            'departments' => $this->db->table('departments')->select('id, department_name')->where('status_id', 1)->orderBy('department_name', 'asc')->get()->getResultArray(),
            'branches' => $this->db->table('branches')->select('id, branch_name')->where('status_id', 1)->orderBy('branch_name', 'asc')->get()->getResultArray(),
            'designations' => $this->db->table('designations')->select('id, designation_name')->where('status_id', 1)->orderBy('designation_name', 'asc')->get()->getResultArray(),
        ];
    }

    public function getEmployees(array $filters = []): array
    {
        $builder = $this->db->table('employee e');
        $builder->select('e.id, e.employee_code, e.first_name, e.last_name, e.email, e.employment_status, e.status, e.status_id, e.doj, e.created_at, d.department_name, ds.designation_name, b.branch_name');
        $builder->join('departments d', 'd.id = e.department_id', 'left');
        $builder->join('designations ds', 'ds.id = e.designation_id', 'left');
        $builder->join('branches b', 'b.id = e.branch_id', 'left');

        $this->applyFilters($builder, $filters);
        $builder->orderBy('e.doj', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function getChartData(array $filters = []): array
    {
        $builder = $this->db->table('employee e');
        $builder->select('COUNT(*) as total, e.department_id, d.department_name');
        $builder->join('departments d', 'd.id = e.department_id', 'left');
        $this->applyFilters($builder, $filters);
        $builder->groupBy('e.department_id, d.department_name');
        $departmentData = $builder->get()->getResultArray();

        $builder = $this->db->table('employee e');
        $builder->select('COUNT(*) as total, e.designation_id, ds.designation_name');
        $builder->join('designations ds', 'ds.id = e.designation_id', 'left');
        $this->applyFilters($builder, $filters);
        $builder->groupBy('e.designation_id, ds.designation_name');
        $designationData = $builder->get()->getResultArray();

        $builder = $this->db->table('employee e');
        $builder->select('COUNT(*) as total, e.branch_id, b.branch_name');
        $builder->join('branches b', 'b.id = e.branch_id', 'left');
        $this->applyFilters($builder, $filters);
        $builder->groupBy('e.branch_id, b.branch_name');
        $branchData = $builder->get()->getResultArray();

        $activeBuilder = $this->db->table('employee e')->select('COUNT(*) as total');
        $this->applyFilters($activeBuilder, $filters);
        $active = $activeBuilder->where('e.status_id', '1')->get()->getRowArray();

        $inactiveBuilder = $this->db->table('employee e')->select('COUNT(*) as total');
        $this->applyFilters($inactiveBuilder, $filters);
        $inactive = $inactiveBuilder->where('e.status_id !=', '1')->get()->getRowArray();

        $recentJoinings = $this->db->table('employee e')
            ->select('e.first_name, e.last_name, e.doj, d.department_name')
            ->join('departments d', 'd.id = e.department_id', 'left');

        $this->applyFilters($recentJoinings, $filters);
        $recentJoinings = $recentJoinings->orderBy('e.doj', 'DESC')->limit(8)->get()->getResultArray();

        return [
            'department' => $departmentData,
            'designation' => $designationData,
            'branch' => $branchData,
            'status' => [
                'active' => (int) ($active['total'] ?? 0),
                'inactive' => (int) ($inactive['total'] ?? 0),
            ],
            'recent_joinings' => $recentJoinings,
        ];
    }

    private function applyFilters($builder, array $filters): void
    {
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $builder->groupStart()->like('e.employee_code', $search)->orLike('CONCAT(e.first_name, " ", e.last_name)', $search)->orLike('e.email', $search)->groupEnd();
        }

        if (!empty($filters['department'])) {
            $builder->where('e.department_id', $filters['department']);
        }

        if (!empty($filters['branch'])) {
            $builder->where('e.branch_id', $filters['branch']);
        }

        if (!empty($filters['designation'])) {
            $builder->where('e.designation_id', $filters['designation']);
        }

        if (!empty($filters['status'])) {
            $statusValue = trim($filters['status']);
            if (in_array($statusValue, ['Confirmed', 'Probation'], true)) {
                $builder->where('e.employment_status', $statusValue);
            } elseif (in_array($statusValue, ['Active', 'Inactive'], true)) {
                $builder->where('e.status', $statusValue);
            } elseif ($statusValue === '1' || $statusValue === '0') {
                $builder->where('e.status_id', $statusValue);
            }
        }

        if (!empty($filters['from_date'])) {
            $builder->where('e.doj >=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $builder->where('e.doj <=', $filters['to_date']);
        }
    }
}

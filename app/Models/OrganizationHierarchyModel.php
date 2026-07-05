<?php

namespace App\Models;

use CodeIgniter\Model;

class OrganizationHierarchyModel extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [];

    public function getHierarchyData(array $filters = []): array
    {
        $builder = $this->db->table('employee e');
        $builder->select('e.id, e.employee_code, e.first_name, e.last_name, e.upload_photo, e.reporting_manager_id, d.department_name, ds.designation_name');
        $builder->join('departments d', 'd.id = e.department_id', 'left');
        $builder->join('designations ds', 'ds.id = e.designation_id', 'left');
        $builder->where('e.deleted_at', null);

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $builder->groupStart()
                ->like('e.employee_code', $search)
                ->orLike('CONCAT(e.first_name, " ", e.last_name)', $search)
                ->groupEnd();
        }

        if (!empty($filters['department'])) {
            $builder->where('e.department_id', $filters['department']);
        }

        $builder->orderBy('e.reporting_manager_id', 'ASC');
        $builder->orderBy('e.first_name', 'ASC');

        $rows = $builder->get()->getResultArray();
        $employeesById = [];

        foreach ($rows as $row) {
            $row['children'] = [];
            $row['full_name'] = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?: 'Unknown Employee';
            $row['avatar_initials'] = $this->getInitials($row['full_name']);
            $employeesById[$row['id']] = $row;
        }

        $visibleIds = [];
        foreach ($rows as $row) {
            $visibleIds[$row['id']] = true;
            $this->collectAncestors($row['id'], $employeesById, $visibleIds);
        }

        $visibleEmployees = [];
        foreach ($employeesById as $employeeId => $employee) {
            if (!empty($visibleIds[$employeeId])) {
                $visibleEmployees[] = $employee;
            }
        }

        $roots = [];
        $visibleMap = [];
        foreach ($visibleEmployees as $employee) {
            $visibleMap[$employee['id']] = $employee;
        }

        foreach ($visibleEmployees as $employee) {
            $managerId = (int) ($employee['reporting_manager_id'] ?? 0);
            if ($managerId > 0 && isset($visibleMap[$managerId])) {
                $visibleMap[$managerId]['children'][] = &$visibleMap[$employee['id']];
            } else {
                $roots[] = &$visibleMap[$employee['id']];
            }
        }

        return [
            'tree' => $roots,
            'departments' => $this->getDepartments(),
            'filters' => $filters,
        ];
    }

    public function getDepartments(): array
    {
        return $this->db->table('departments')
            ->select('id, department_name')
            ->where('status_id', 1)
            ->orderBy('department_name', 'asc')
            ->get()
            ->getResultArray();
    }

    private function collectAncestors(int $employeeId, array $employeesById, array &$visibleIds): void
    {
        if (!isset($employeesById[$employeeId])) {
            return;
        }

        $employee = $employeesById[$employeeId];
        $managerId = (int) ($employee['reporting_manager_id'] ?? 0);

        if ($managerId > 0 && isset($employeesById[$managerId])) {
            $visibleIds[$managerId] = true;
            $this->collectAncestors($managerId, $employeesById, $visibleIds);
        }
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

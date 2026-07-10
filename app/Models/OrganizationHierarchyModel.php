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

    protected $companyId = 1;

    public function setCompanyId(int $companyId): self
    {
        $this->companyId = max(1, $companyId);

        return $this;
    }

    public function getEmployeeById(int $employeeId): array
    {
        $row = $this->db->table('employee e')
            ->select('e.id, e.employee_code, e.first_name, e.last_name, e.upload_photo, e.reporting_manager_id, d.department_name, ds.designation_name')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->join('designations ds', 'ds.id = e.designation_id', 'left')
            ->where('e.id', $employeeId)
            ->where('e.company_id', $this->companyId)
            ->where('e.deleted_at', null)
            ->get()
            ->getRowArray();

        return $row ? $this->formatEmployee($row) : [];
    }

    public function getRootEmployees(): array
    {
        $rows = $this->db->table('employee e')
            ->select('e.id, e.employee_code, e.first_name, e.last_name, e.upload_photo, e.reporting_manager_id, d.department_name, ds.designation_name')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->join('designations ds', 'ds.id = e.designation_id', 'left')
            ->join('employee manager', 'manager.id = e.reporting_manager_id AND manager.company_id = ' . (int) $this->companyId . ' AND manager.deleted_at IS NULL', 'left')
            ->where('e.company_id', $this->companyId)
            ->where('e.deleted_at', null)
            ->groupStart()
                ->where('e.reporting_manager_id', null)
                ->orWhere('e.reporting_manager_id', 0)
                ->orWhere('manager.id', null)
            ->groupEnd()
            ->orderBy('e.first_name', 'ASC')
            ->orderBy('e.last_name', 'ASC')
            ->get()
            ->getResultArray();

        return array_map(function (array $row): array {
            return $this->formatEmployee($row, $this->hasDirectReports((int) $row['id']));
        }, $rows);
    }

    public function getDirectReports(int $managerId): array
    {
        $rows = $this->db->table('employee e')
            ->select('e.id, e.employee_code, e.first_name, e.last_name, e.upload_photo, e.reporting_manager_id, d.department_name, ds.designation_name')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->join('designations ds', 'ds.id = e.designation_id', 'left')
            ->where('e.company_id', $this->companyId)
            ->where('e.reporting_manager_id', $managerId)
            ->where('e.deleted_at', null)
            ->orderBy('e.first_name', 'ASC')
            ->orderBy('e.last_name', 'ASC')
            ->get()
            ->getResultArray();

        return array_map(function (array $row): array {
            return $this->formatEmployee($row, $this->hasDirectReports((int) $row['id']));
        }, $rows);
    }

    private function hasDirectReports(int $employeeId): bool
    {
        $count = $this->db->table('employee')
            ->where('company_id', $this->companyId)
            ->where('reporting_manager_id', $employeeId)
            ->where('deleted_at', null)
            ->countAllResults();

        return $count > 0;
    }

    private function formatEmployee(array $row, bool $hasDirectReports = false): array
    {
        $row['full_name'] = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?: 'Unknown Employee';
        $row['avatar_initials'] = $this->getInitials($row['full_name']);
        $row['has_direct_reports'] = $hasDirectReports;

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

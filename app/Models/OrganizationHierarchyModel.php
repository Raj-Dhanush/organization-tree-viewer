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

    protected $companyId = 0;

    public function setCompanyId(int $companyId): self
    {
        $this->companyId = max(0, $companyId);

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
        return $this->getHierarchyTree()['roots'];
    }

    public function getDirectReports(int $managerId): array
    {
        if ($managerId <= 0) {
            return [];
        }

        $hierarchy = $this->getHierarchyTree();
        $manager = $this->findNodeById($hierarchy['roots'], $managerId);

        return $manager['children'] ?? [];
    }

    public function getHierarchyTree(): array
    {
        $rows = $this->getAllEmployees();
        if (empty($rows)) {
            return [
                'roots' => [],
                'issues' => [
                    'circular_references' => [],
                    'disconnected_employees' => [],
                ],
            ];
        }

        $employeesById = [];
        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $employeesById[$id] = $this->formatEmployee($row);
            $employeesById[$id]['children'] = [];
            $employeesById[$id]['hierarchy_warning'] = '';
        }

        $childrenByManager = [];
        $rootIds = [];
        $disconnectedIds = [];

        foreach ($employeesById as $id => $employee) {
            $managerId = (int) ($employee['reporting_manager_id'] ?? 0);

            if ($managerId === 0) {
                $rootIds[] = $id;
                continue;
            }

            if (! isset($employeesById[$managerId]) || $managerId === $id) {
                $disconnectedIds[$id] = true;
                continue;
            }

            $childrenByManager[$managerId][] = $id;
        }

        $circularIds = $this->detectCircularReferences($employeesById);
        foreach (array_keys($circularIds) as $id) {
            $disconnectedIds[$id] = true;
        }

        $visited = [];
        $roots = [];

        foreach ($rootIds as $rootId) {
            $node = $this->buildNode($rootId, $employeesById, $childrenByManager, $visited, $circularIds);
            if ($node !== null) {
                $roots[] = $node;
            }
        }

        foreach (array_keys($employeesById) as $id) {
            if (isset($visited[$id])) {
                continue;
            }

            $node = $this->buildNode($id, $employeesById, $childrenByManager, $visited, $circularIds);
            if ($node === null) {
                continue;
            }

            if (! empty($circularIds[$id])) {
                $node['hierarchy_warning'] = 'Circular reporting reference detected. This branch was separated to keep the chart readable.';
            } elseif (! empty($disconnectedIds[$id])) {
                $node['hierarchy_warning'] = 'Reporting manager was not found in this company. This employee was shown separately.';
            }

            $roots[] = $node;
            $disconnectedIds[$id] = true;
        }

        return [
            'roots' => $roots,
            'issues' => [
                'circular_references' => array_keys($circularIds),
                'disconnected_employees' => array_keys($disconnectedIds),
            ],
        ];
    }

    private function getAllEmployees(): array
    {
        if ($this->companyId <= 0) {
            return [];
        }

        $rows = $this->db->table('employee e')
            ->select('e.id, e.employee_code, e.first_name, e.last_name, e.upload_photo, e.reporting_manager_id, d.department_name, ds.designation_name')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->join('designations ds', 'ds.id = e.designation_id', 'left')
            ->where('e.company_id', $this->companyId)
            ->where('e.deleted_at', null)
            ->orderBy('e.first_name', 'ASC')
            ->orderBy('e.last_name', 'ASC')
            ->get()
            ->getResultArray();

        return $rows;
    }

    private function buildNode(int $id, array $employeesById, array $childrenByManager, array &$visited, array $circularIds): ?array
    {
        if (! isset($employeesById[$id]) || isset($visited[$id])) {
            return null;
        }

        $visited[$id] = true;
        $node = $employeesById[$id];

        if (! empty($circularIds[$id])) {
            $node['hierarchy_warning'] = 'Circular reporting reference detected. This branch was separated to keep the chart readable.';
        }

        foreach ($childrenByManager[$id] ?? [] as $childId) {
            $child = $this->buildNode($childId, $employeesById, $childrenByManager, $visited, $circularIds);
            if ($child !== null) {
                $node['children'][] = $child;
            }
        }

        $node['has_direct_reports'] = ! empty($node['children']);

        return $node;
    }

    private function detectCircularReferences(array $employeesById): array
    {
        $state = [];
        $circularIds = [];

        foreach (array_keys($employeesById) as $id) {
            $this->visitForCycle($id, $employeesById, $state, [], $circularIds);
        }

        return $circularIds;
    }

    private function visitForCycle(int $id, array $employeesById, array &$state, array $path, array &$circularIds): void
    {
        if (! isset($employeesById[$id])) {
            return;
        }

        if (($state[$id] ?? '') === 'visiting') {
            $cycleStart = array_search($id, $path, true);
            $cyclePath = $cycleStart === false ? [$id] : array_slice($path, $cycleStart);
            foreach ($cyclePath as $cycleId) {
                $circularIds[$cycleId] = true;
            }

            return;
        }

        if (($state[$id] ?? '') === 'visited') {
            return;
        }

        $state[$id] = 'visiting';
        $path[] = $id;

        $managerId = (int) ($employeesById[$id]['reporting_manager_id'] ?? 0);
        if ($managerId > 0) {
            if ($managerId === $id) {
                $circularIds[$id] = true;
            } else {
                $this->visitForCycle($managerId, $employeesById, $state, $path, $circularIds);
            }
        }

        $state[$id] = 'visited';
    }

    private function findNodeById(array $nodes, int $employeeId): ?array
    {
        foreach ($nodes as $node) {
            if ((int) ($node['id'] ?? 0) === $employeeId) {
                return $node;
            }

            $match = $this->findNodeById($node['children'] ?? [], $employeeId);
            if ($match !== null) {
                return $match;
            }
        }

        return null;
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

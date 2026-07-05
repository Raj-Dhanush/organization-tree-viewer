<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [];

    public function getCurrentUserProfile(?int $userId): array
    {
        $builder = $this->db->table('employee e');
        $builder->select('e.id, e.employee_code, e.first_name, e.last_name, e.email, e.contact_number, e.employment_status, e.doj, e.company_id, e.branch_id, e.department_id, e.designation_id, c.company_name, b.branch_name, d.department_name, ds.designation_name');
        $builder->join('companies c', 'c.id = e.company_id', 'left');
        $builder->join('branches b', 'b.id = e.branch_id', 'left');
        $builder->join('departments d', 'd.id = e.department_id', 'left');
        $builder->join('designations ds', 'ds.id = e.designation_id', 'left');
        $builder->where('e.user_id', $userId);
        $builder->where('e.deleted_at', null);

        $row = $builder->get()->getRowArray();

        if (empty($row)) {
            return [];
        }

        $row['full_name'] = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?: 'Unknown Employee';
        $row['avatar_initials'] = $this->getInitials($row['full_name']);

        return $row;
    }

    public function getCompanyInfo(): array
    {
        $builder = $this->db->table('companies');
        $builder->select('*');
        $builder->orderBy('id', 'asc');

        $row = $builder->get()->getRowArray();

        return $row ?? [];
    }

    public function getMasterItems(string $table): array
    {
        $builder = $this->db->table($table);
        $builder->select('*');

        $fields = $this->db->getFieldData($table);
        $fieldNames = array_column($fields, 'name');

        $statusField = $this->findPreferredField($fieldNames, ['status_id', 'status', 'is_active', 'active']);
        if ($statusField !== null && in_array($statusField, $fieldNames, true)) {
            $builder->where($statusField, 1);
        }

        $builder->orderBy('id', 'asc');

        return $builder->get()->getResultArray();
    }

    private function findPreferredField(array $fieldNames, array $preferred): ?string
    {
        foreach ($preferred as $candidate) {
            if (in_array($candidate, $fieldNames, true)) {
                return $candidate;
            }
        }

        return null;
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

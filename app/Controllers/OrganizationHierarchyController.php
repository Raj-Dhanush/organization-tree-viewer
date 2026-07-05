<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\OrganizationHierarchyModel;

class OrganizationHierarchyController extends BaseController
{
    public function index()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $filters = [
            'search' => trim($this->request->getGet('search') ?? ''),
            'department' => $this->request->getGet('department') ?? '',
        ];

        $model = new OrganizationHierarchyModel();
        $data = $model->getHierarchyData($filters);

        return view('organization_hierarchy', [
            'tree' => $data['tree'],
            'departments' => $data['departments'],
            'filters' => $data['filters'],
            'employeeName' => trim((session()->get('first_name') ?? '') . ' ' . (session()->get('last_name') ?? '')) ?: 'Employee',
            'employeeRole' => $this->resolveRoleName(session()->get('role_id')),
            'pageTitle' => 'Organization Hierarchy',
            'activeNav' => 'organization-hierarchy',
        ]);
    }

    private function resolveRoleName($roleId): string
    {
        $roleMap = [
            1 => 'Administrator',
            2 => 'Employee',
            3 => 'Manager',
            4 => 'HR',
        ];

        return $roleMap[$roleId] ?? 'User';
    }
}

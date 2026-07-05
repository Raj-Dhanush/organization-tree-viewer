<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeeDirectoryModel;

class EmployeeDirectoryController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $model = new EmployeeDirectoryModel();
        $page = (int) ($this->request->getGet('page') ?? 1);
        $page = max(1, $page);

        $filters = [
            'search' => $this->request->getGet('search') ?? '',
            'department' => $this->request->getGet('department') ?? '',
            'designation' => $this->request->getGet('designation') ?? '',
            'employment_status' => $this->request->getGet('employment_status') ?? '',
            'sort_by' => $this->request->getGet('sort_by') ?? 'employee_code',
            'sort_direction' => $this->request->getGet('sort_direction') ?? 'asc',
        ];

        $data = $model->getEmployees($filters, $page);
        $options = $model->getFilterOptions();

        $data['filters'] = $filters;
        $data['filterOptions'] = $options;
        $data['currentUser'] = [
            'first_name' => session()->get('first_name') ?? 'User',
            'last_name' => session()->get('last_name') ?? '',
        ];
        $data['employeeName'] = trim((session()->get('first_name') ?? '') . ' ' . (session()->get('last_name') ?? '')) ?: 'Employee';
        $data['employeeRole'] = $this->resolveRoleName(session()->get('role_id'));
        $data['pageTitle'] = 'Employee Directory';
        $data['activeNav'] = 'employee-directory';

        return view('employee_directory', $data);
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

<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeeProfileModel;

class EmployeeProfileController extends BaseController
{
    public function index($employeeId = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $employeeId = (int) $employeeId;

        if ($employeeId <= 0) {
            return redirect()->to('/employee-directory');
        }

        $model = new EmployeeProfileModel();
        $employee = $model->getEmployeeProfile($employeeId);

        if (empty($employee)) {
            return redirect()->to('/employee-directory');
        }

        return view('employee_profile', [
            'employee' => $employee,
            'employeeName' => trim((session()->get('first_name') ?? '') . ' ' . (session()->get('last_name') ?? '')) ?: 'Employee',
            'employeeRole' => $this->resolveRoleName(session()->get('role_id')),
            'pageTitle' => 'Employee Profile',
            'activeNav' => 'employee-directory',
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

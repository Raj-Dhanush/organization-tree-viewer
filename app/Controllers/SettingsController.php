<?php

namespace App\Controllers;

use App\Models\SettingsModel;

class SettingsController extends BaseController
{
    public function index()
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $model = new SettingsModel();
        $profile = $model->getCurrentUserProfile($session->get('user_id'));
        $company = $model->getCompanyInfo();
        $branches = $model->getMasterItems('branches');
        $departments = $model->getMasterItems('departments');
        $designations = $model->getMasterItems('designations');

        return view('settings', [
            'employeeName' => trim(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? '')) ?: 'Employee',
            'employeeRole' => $this->resolveRoleName($session->get('role_id')),
            'pageTitle' => 'Settings',
            'activeNav' => 'settings',
            'profile' => $profile,
            'company' => $company,
            'branches' => $branches,
            'departments' => $departments,
            'designations' => $designations,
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

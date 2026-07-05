<?php

namespace App\Controllers;

use App\Models\DashboardModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $dashboardModel = new DashboardModel();
        $employee = $dashboardModel->getEmployeeByUserId($session->get('user_id'));
        $summary = $dashboardModel->getEmployeeSummary();

        $firstName = $employee['first_name'] ?? 'Employee';
        $employeeName = trim(($employee['first_name'] ?? '') . ' ' . ($employee['last_name'] ?? '')) ?: 'Employee';
        $employeeRole = $this->resolveRoleName($session->get('role_id'));
        $greeting = $this->getGreeting();

        return view('dashboard', [
            'firstName' => $firstName,
            'employeeName' => $employeeName,
            'employeeRole' => $employeeRole,
            'greeting' => $greeting,
            'today' => date('l, F j, Y'),
            'summary' => $summary,
            'pageTitle' => 'Dashboard',
            'activeNav' => 'dashboard',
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

    private function getGreeting(): string
    {
        $hour = (int) date('G');

        if ($hour < 12) {
            return 'Good Morning';
        }

        if ($hour < 17) {
            return 'Good Afternoon';
        }

        return 'Good Evening';
    }
}

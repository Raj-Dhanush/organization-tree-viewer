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

        $companyId = (int) ($this->request->getGet('company_id') ?? 1);
        $model = new OrganizationHierarchyModel();
        $model->setCompanyId($companyId);
        $rootEmployees = $model->getRootEmployees();

        return view('organization_hierarchy', [
            'rootEmployees' => $rootEmployees,
            'companyId' => $companyId,
            'pageTitle' => 'Organization Hierarchy',
        ]);
    }

    public function loadChildren()
    {
        if (! session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }

        $employeeId = (int) ($this->request->getGet('employee_id') ?? 0);
        $companyId = (int) ($this->request->getGet('company_id') ?? 1);
        if ($employeeId <= 0) {
            return $this->response->setStatusCode(400)->setBody('Invalid employee id');
        }

        $model = new OrganizationHierarchyModel();
        $model->setCompanyId($companyId);
        $children = $model->getDirectReports($employeeId);

        return view('partials/organization_hierarchy_children', [
            'employees' => $children,
        ]);
    }
}

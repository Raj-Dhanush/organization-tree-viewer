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

        $companyId = $this->resolveSelectedCompanyId();
        $model = new OrganizationHierarchyModel();
        $model->setCompanyId($companyId);
        $hierarchy = $model->getHierarchyTree();

        return view('organization_hierarchy', [
            'rootEmployees' => $hierarchy['roots'],
            'hierarchyIssues' => $hierarchy['issues'],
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
        $companyId = $this->resolveSelectedCompanyId();
        if ($employeeId <= 0) {
            return $this->response->setStatusCode(400)->setBody('Invalid employee id');
        }

        $model = new OrganizationHierarchyModel();
        $model->setCompanyId($companyId);
        $children = $model->getDirectReports($employeeId);

        $html = '';
        foreach ($children as $child) {
            $html .= view('partials/organization_hierarchy_node', ['node' => $child]);
        }

        return $this->response->setBody($html);
    }

    private function resolveSelectedCompanyId(): int
    {
        $requestCompanyId = (int) ($this->request->getGet('company_id') ?? 0);
        if ($requestCompanyId > 0) {
            return $requestCompanyId;
        }

        foreach (['company_id', 'selected_company_id', 'current_company_id'] as $sessionKey) {
            $sessionCompanyId = (int) (session()->get($sessionKey) ?? 0);
            if ($sessionCompanyId > 0) {
                return $sessionCompanyId;
            }
        }

        return 1;
    }
}

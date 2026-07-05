<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ReportsModel;
use CodeIgniter\HTTP\ResponseInterface;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportsController extends BaseController
{
    public function index()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $filters = [
            'search' => trim($this->request->getGet('search') ?? ''),
            'department' => $this->request->getGet('department') ?? '',
            'branch' => $this->request->getGet('branch') ?? '',
            'designation' => $this->request->getGet('designation') ?? '',
            'status' => $this->request->getGet('status') ?? '',
            'from_date' => $this->request->getGet('from_date') ?? '',
            'to_date' => $this->request->getGet('to_date') ?? '',
        ];

        $model = new ReportsModel();
        $summary = $model->getSummary();
        $filterOptions = $model->getFilterOptions();
        $rows = $model->getEmployees($filters);
        $chartData = $model->getChartData($filters);

        return view('reports', [
            'employeeName' => trim((session()->get('first_name') ?? '') . ' ' . (session()->get('last_name') ?? '')) ?: 'Employee',
            'employeeRole' => $this->resolveRoleName(session()->get('role_id')),
            'pageTitle' => 'Reports',
            'activeNav' => 'reports',
            'summary' => $summary,
            'filters' => $filters,
            'filterOptions' => $filterOptions,
            'rows' => $rows,
            'chartData' => $chartData,
        ]);
    }

    public function exportPdf()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $filters = [
            'search' => trim($this->request->getGet('search') ?? ''),
            'department' => $this->request->getGet('department') ?? '',
            'branch' => $this->request->getGet('branch') ?? '',
            'designation' => $this->request->getGet('designation') ?? '',
            'status' => $this->request->getGet('status') ?? '',
            'from_date' => $this->request->getGet('from_date') ?? '',
            'to_date' => $this->request->getGet('to_date') ?? '',
        ];

        $model = new ReportsModel();
        $filterOptions = $model->getFilterOptions();
        $rows = $model->getEmployees($filters);
        $pdfContent = $this->buildPdf($rows, $filters, $filterOptions);
        $filename = 'reports-' . date('YmdHis') . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdfContent);
    }

    public function exportExcel()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $filters = [
            'search' => trim($this->request->getGet('search') ?? ''),
            'department' => $this->request->getGet('department') ?? '',
            'branch' => $this->request->getGet('branch') ?? '',
            'designation' => $this->request->getGet('designation') ?? '',
            'status' => $this->request->getGet('status') ?? '',
            'from_date' => $this->request->getGet('from_date') ?? '',
            'to_date' => $this->request->getGet('to_date') ?? '',
        ];

        $rows = (new ReportsModel())->getEmployees($filters);
        $filename = 'reports-' . date('YmdHis') . '.csv';
        $csvContent = $this->buildCsv($rows);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csvContent);
    }

    private function buildCsv(array $rows): string
    {
        $headers = ['Employee Code', 'Name', 'Department', 'Designation', 'Branch', 'Status', 'DOJ', 'Email'];

        ob_start();
        $out = fopen('php://output', 'w');
        fputcsv($out, $headers);

        foreach ($rows as $row) {
            fputcsv($out, [
                $row['employee_code'] ?? '',
                trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')),
                $row['department_name'] ?? '',
                $row['designation_name'] ?? '',
                $row['branch_name'] ?? '',
                $row['status'] ?? $row['employment_status'] ?? '',
                $row['doj'] ?? '',
                $row['email'] ?? '',
            ]);
        }

        fclose($out);

        return ob_get_clean();
    }

    private function buildPdf(array $rows, array $filters = [], array $filterOptions = []): string
    {
        $displayFilters = $this->resolveFilterDisplayValues($filters, $filterOptions);

        $html = view('reports_pdf', [
            'generatedAt' => date('Y-m-d H:i:s'),
            'filters' => $displayFilters,
            'rows' => $rows,
            'totalRecords' => count($rows),
        ]);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    private function resolveFilterDisplayValues(array $filters, array $filterOptions): array
    {
        return [
            'search' => $filters['search'] ?? '' ?: 'All',
            'department' => $this->resolveFilterValue($filters['department'] ?? '', $filterOptions['departments'] ?? [], 'department_name'),
            'branch' => $this->resolveFilterValue($filters['branch'] ?? '', $filterOptions['branches'] ?? [], 'branch_name'),
            'designation' => $this->resolveFilterValue($filters['designation'] ?? '', $filterOptions['designations'] ?? [], 'designation_name'),
            'status' => $filters['status'] ?? '' ?: 'All',
            'from_date' => $filters['from_date'] ?? '' ?: 'All',
            'to_date' => $filters['to_date'] ?? '' ?: 'All',
        ];
    }

    private function resolveFilterValue($selectedValue, array $options, string $nameKey): string
    {
        if ($selectedValue === '' || $selectedValue === null) {
            return 'All';
        }

        foreach ($options as $option) {
            if (($option['id'] ?? '') == $selectedValue) {
                return $option[$nameKey] ?? (string) $selectedValue;
            }
        }

        return (string) $selectedValue;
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>ELTRIVE Employee Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #111827;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            margin-bottom: 16px;
            border-bottom: 2px solid #0f9d58;
            padding-bottom: 8px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            color: #0f9d58;
            margin-bottom: 4px;
        }
        .meta {
            color: #4b5563;
            margin-bottom: 4px;
        }
        .filters {
            margin: 12px 0 16px;
            padding: 10px 12px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }
        .filters strong {
            display: inline-block;
            min-width: 95px;
            margin-right: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background: #f3f4f6;
        }
        .summary {
            margin: 8px 0 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">ELTRIVE Employee Report</div>
        <div class="meta">Generated: <?= esc($generatedAt) ?></div>
        <div class="meta">Total Records: <?= esc($totalRecords) ?></div>
    </div>

    <div class="summary">Applied Filters</div>
    <div class="filters">
        <div><strong>Search:</strong> <?= esc($filters['search'] ?? 'All') ?></div>
        <div><strong>Department:</strong> <?= esc($filters['department'] ?? 'All') ?></div>
        <div><strong>Branch:</strong> <?= esc($filters['branch'] ?? 'All') ?></div>
        <div><strong>Designation:</strong> <?= esc($filters['designation'] ?? 'All') ?></div>
        <div><strong>Status:</strong> <?= esc($filters['status'] ?? 'All') ?></div>
        <div><strong>From Date:</strong> <?= esc($filters['from_date'] ?? 'All') ?></div>
        <div><strong>To Date:</strong> <?= esc($filters['to_date'] ?? 'All') ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Employee Code</th>
                <th>Name</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Status</th>
                <th>DOJ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= esc($row['employee_code'] ?? 'N/A') ?></td>
                    <td><?= esc(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))) ?></td>
                    <td><?= esc($row['department_name'] ?? 'N/A') ?></td>
                    <td><?= esc($row['designation_name'] ?? 'N/A') ?></td>
                    <td><?= esc($row['status'] ?? $row['employment_status'] ?? 'N/A') ?></td>
                    <td><?= esc($row['doj'] ?? 'N/A') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

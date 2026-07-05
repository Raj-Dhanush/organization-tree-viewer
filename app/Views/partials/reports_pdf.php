<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Report</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f172a; }
        h2 { margin-bottom: 0.25rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #dbe2ea; padding: 0.5rem; font-size: 12px; }
        th { background: #f4f7fb; text-align: left; }
    </style>
</head>
<body>
    <h2>ELTRIVE Employee Report</h2>
    <p>Generated on <?= esc(date('Y-m-d H:i:s')) ?></p>
    <table>
        <thead>
            <tr>
                <th>Employee</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Branch</th>
                <th>Status</th>
                <th>Date of Joining</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= esc(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))) ?></td>
                    <td><?= esc($row['department_name'] ?? '—') ?></td>
                    <td><?= esc($row['designation_name'] ?? '—') ?></td>
                    <td><?= esc($row['branch_name'] ?? '—') ?></td>
                    <td><?= esc($row['employment_status'] ?? 'Unknown') ?></td>
                    <td><?= esc($row['doj'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

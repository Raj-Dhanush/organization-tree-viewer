<div class="reports-card table-card">
    <div class="reports-card-header d-flex justify-content-between align-items-center">
        <span>Filtered Employee Report</span>
        <span class="reports-badge"><?= esc(count($rows)) ?> records</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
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
                <?php if (!empty($rows)): ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))) ?></div>
                                <div class="small text-muted"><?= esc($row['employee_code'] ?? '') ?> · <?= esc($row['email'] ?? '') ?></div>
                            </td>
                            <td><?= esc($row['department_name'] ?? '—') ?></td>
                            <td><?= esc($row['designation_name'] ?? '—') ?></td>
                            <td><?= esc($row['branch_name'] ?? '—') ?></td>
                            <td><span class="badge rounded-pill <?= ($row['employment_status'] ?? '') === 'Confirmed' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' ?>"><?= esc($row['employment_status'] ?? 'Unknown') ?></span></td>
                            <td><?= esc($row['doj'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No records found for the selected filters.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

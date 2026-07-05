<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12">
        <div class="card directory-shell border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                    <div>
                        <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.24em; font-size: 0.75rem;">Directory</p>
                        <h3 class="fw-bold mb-1 directory-page-title">Employee Directory</h3>
                        <p class="mb-0 directory-page-subtitle">Browse employees, filter by department or role, and review the current team roster.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= esc(base_url('dashboard')) ?>" class="btn btn-outline-secondary rounded-pill px-3">Back to Dashboard</a>
                        <button class="btn btn-primary rounded-pill px-3">Add Employee</button>
                    </div>
                </div>

                <form method="get" class="row g-3 mb-4">
                    <div class="col-12 col-lg-4">
                        <label class="form-label small text-muted">Search</label>
                        <input type="text" name="search" class="form-control rounded-pill" placeholder="Name, email, code" value="<?= esc($filters['search'] ?? '') ?>">
                    </div>
                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label small text-muted">Department</label>
                        <select name="department" class="form-select rounded-pill">
                            <option value="">All Departments</option>
                            <?php foreach ($filterOptions['departments'] as $dept): ?>
                                <option value="<?= esc($dept['id']) ?>" <?= ($filters['department'] ?? '') == $dept['id'] ? 'selected' : '' ?>><?= esc($dept['department_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label small text-muted">Designation</label>
                        <select name="designation" class="form-select rounded-pill">
                            <option value="">All Designations</option>
                            <?php foreach ($filterOptions['designations'] as $des): ?>
                                <option value="<?= esc($des['id']) ?>" <?= ($filters['designation'] ?? '') == $des['id'] ? 'selected' : '' ?>><?= esc($des['designation_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label small text-muted">Status</label>
                        <select name="employment_status" class="form-select rounded-pill">
                            <option value="">All Statuses</option>
                            <option value="Probation" <?= ($filters['employment_status'] ?? '') === 'Probation' ? 'selected' : '' ?>>Probation</option>
                            <option value="Confirmed" <?= ($filters['employment_status'] ?? '') === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-lg-2 d-flex align-items-end">
                        <button class="btn btn-primary rounded-pill w-100">Apply Filters</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Status</th>
                                <th>Manager</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($rows)): ?>
                                <?php foreach ($rows as $employee): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                                    <?= esc(substr(($employee['first_name'] ?? 'E'), 0, 1)) ?><?= esc(substr(($employee['last_name'] ?? ''), 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold"><?= esc($employee['first_name'] . ' ' . $employee['last_name']) ?></div>
                                                    <div class="small text-muted"><?= esc($employee['employee_code']) ?> · <?= esc($employee['email']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= esc($employee['department_name'] ?? '—') ?></td>
                                        <td><?= esc($employee['designation_name'] ?? '—') ?></td>
                                        <td>
                                            <span class="badge rounded-pill <?= ($employee['employment_status'] ?? '') === 'Confirmed' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' ?>">
                                                <?= esc($employee['employment_status'] ?? 'Unknown') ?>
                                            </span>
                                        </td>
                                        <td><?= esc(($employee['manager_first_name'] ?? '') . ' ' . ($employee['manager_last_name'] ?? '')) ?: '—' ?></td>
                                        <td class="text-end">
                                            <a href="<?= esc(base_url('employee-profile/' . $employee['id'])) ?>" class="btn btn-sm btn-outline-primary rounded-pill">View Profile</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No employees found for the selected filters.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav class="mt-4" aria-label="Directory pagination">
                        <ul class="pagination justify-content-end">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php
                                $query = $_GET;
                                $query['page'] = $i;
                                $url = '?' . http_build_query($query);
                                ?>
                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                    <a class="page-link rounded-pill mx-1" href="<?= esc($url) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

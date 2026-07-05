<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
            <div>
                <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.24em; font-size: 0.75rem;">Employee Profile</p>
                <h3 class="fw-bold mb-1"><?= esc($employee['full_name']) ?></h3>
                <p class="text-muted mb-0">A detailed view of the selected employee record.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= esc(base_url('employee-directory')) ?>" class="btn btn-outline-secondary rounded-pill px-3">Back to Employee Directory</a>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-column align-items-center text-center">
                    <?php
                    $photoPath = $employee['upload_photo'] ?? '';
                    $hasPhoto = !empty($photoPath);
                    $photoExists = false;

                    if ($hasPhoto) {
                        if (preg_match('#^https?://#i', $photoPath)) {
                            $photoExists = true;
                        } else {
                            $photoExists = is_file(FCPATH . ltrim($photoPath, '/'));
                        }
                    }
                    ?>
                    <?php if ($photoExists): ?>
                        <img src="<?= esc($photoPath && preg_match('#^https?://#i', $photoPath) ? $photoPath : base_url($photoPath)) ?>" alt="<?= esc($employee['full_name']) ?>" class="rounded-circle border border-3 border-primary-subtle shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                    <?php else: ?>
                        <img src="<?= esc(base_url('assets/default-avatar.svg')) ?>" alt="Default avatar" class="rounded-circle border border-3 border-primary-subtle shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                    <?php endif; ?>
                    <h4 class="fw-bold mt-4 mb-1"><?= esc($employee['full_name']) ?></h4>
                    <p class="text-muted mb-3"><?= esc($employee['designation_name'] ?? '—') ?></p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2"><?= esc($employee['employee_code']) ?></span>
                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2"><?= esc($employee['employment_status'] ?? 'Unknown') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 p-lg-5">
                <h5 class="fw-bold mb-4">Personal Information</h5>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Full Name</div>
                            <div class="fw-semibold"><?= esc($employee['full_name']) ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Email</div>
                            <div class="fw-semibold"><?= esc($employee['email'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Mobile</div>
                            <div class="fw-semibold"><?= esc($employee['contact_number'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Department</div>
                            <div class="fw-semibold"><?= esc($employee['department_name'] ?? '—') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 p-lg-5">
                <h5 class="fw-bold mb-4">Employment Details</h5>
                <div class="row g-3">
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Employee Code</div>
                            <div class="fw-semibold"><?= esc($employee['employee_code'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Designation</div>
                            <div class="fw-semibold"><?= esc($employee['designation_name'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Employment Status</div>
                            <div class="fw-semibold"><?= esc($employee['employment_status'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Date of Joining</div>
                            <div class="fw-semibold"><?= esc($employee['doj'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Company</div>
                            <div class="fw-semibold"><?= esc($employee['company_name'] ?? '—') ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small mb-1">Branch</div>
                            <div class="fw-semibold"><?= esc($employee['branch_name'] ?? '—') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 p-lg-5">
                <h5 class="fw-bold mb-4">Reporting Information</h5>
                <div class="p-3 rounded-4 border">
                    <div class="text-muted small mb-1">Reporting Manager</div>
                    <a href="#" class="fw-semibold text-decoration-none text-primary"><?= esc($employee['manager_full_name']) ?></a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="settings-page">
    <div class="settings-shell">
        <div class="reports-header">
            <div>
                <p class="text-uppercase fw-semibold mb-2 reports-header-label">System</p>
                <h3 class="fw-bold mb-1 reports-header-title">Settings</h3>
                <p class="mb-0 reports-header-subtitle">Manage the organization essentials and personal preferences.</p>
            </div>
        </div>

        <div class="settings-grid">
            <section class="settings-card">
                <div class="settings-card-header">
                    <div>
                        <h5 class="fw-bold mb-1">Company Information</h5>
                        <p class="mb-0 text-muted">Organization details from the master records.</p>
                    </div>
                </div>
                <div class="settings-card-body">
                    <?php if (!empty($company)): ?>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <div class="settings-field">
                                    <span class="settings-field-label">Company Name</span>
                                    <strong><?= esc($company['company_name'] ?? '—') ?></strong>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="settings-field">
                                    <span class="settings-field-label">Status</span>
                                    <strong><?= esc($company['status'] ?? $company['status_id'] ?? '—') ?></strong>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">No company details available.</div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="settings-card">
                <div class="settings-card-header">
                    <div>
                        <h5 class="fw-bold mb-1">Branch Management</h5>
                        <p class="mb-0 text-muted">Branch records from the database.</p>
                    </div>
                    <div class="settings-search">
                        <input type="search" class="form-control form-control-sm" placeholder="Search branches" aria-label="Search branches" data-settings-search="branches">
                    </div>
                </div>
                <div class="settings-card-body">
                    <?php if (!empty($branches)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($branches as $branch): ?>
                                        <tr>
                                            <td><?= esc($branch['branch_name'] ?? '—') ?></td>
                                            <td><?= esc($branch['status'] ?? $branch['status_id'] ?? '—') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">No branches found.</div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="settings-card">
                <div class="settings-card-header">
                    <div>
                        <h5 class="fw-bold mb-1">Department Management</h5>
                        <p class="mb-0 text-muted">Department records from the database.</p>
                    </div>
                    <div class="settings-search">
                        <input type="search" class="form-control form-control-sm" placeholder="Search departments" aria-label="Search departments" data-settings-search="departments">
                    </div>
                </div>
                <div class="settings-card-body">
                    <?php if (!empty($departments)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($departments as $department): ?>
                                        <tr>
                                            <td><?= esc($department['department_name'] ?? '—') ?></td>
                                            <td><?= esc($department['status'] ?? $department['status_id'] ?? '—') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">No departments found.</div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="settings-card">
                <div class="settings-card-header">
                    <div>
                        <h5 class="fw-bold mb-1">Designation Management</h5>
                        <p class="mb-0 text-muted">Designation records from the database.</p>
                    </div>
                    <div class="settings-search">
                        <input type="search" class="form-control form-control-sm" placeholder="Search designations" aria-label="Search designations" data-settings-search="designations">
                    </div>
                </div>
                <div class="settings-card-body">
                    <?php if (!empty($designations)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0" data-settings-table="designations">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($designations as $designation): ?>
                                        <tr>
                                            <td><?= esc($designation['designation_name'] ?? '—') ?></td>
                                            <td><?= esc($designation['status'] ?? $designation['status_id'] ?? '—') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">No designations found.</div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="settings-card">
                <div class="settings-card-header">
                    <div>
                        <h5 class="fw-bold mb-1">User Profile</h5>
                        <p class="mb-0 text-muted">Your signed-in employee information.</p>
                    </div>
                </div>
                <div class="settings-card-body">
                    <?php if (!empty($profile)): ?>
                        <div class="profile-summary">
                            <div class="profile-avatar"><?= esc($profile['avatar_initials'] ?? 'EP') ?></div>
                            <div>
                                <h6 class="fw-bold mb-1"><?= esc($profile['full_name'] ?? 'Unknown Employee') ?></h6>
                                <p class="mb-1 text-muted"><?= esc($profile['email'] ?? '—') ?></p>
                                <p class="mb-2 text-muted"><?= esc($profile['designation_name'] ?? '—') ?> • <?= esc($profile['department_name'] ?? '—') ?></p>
                                <button class="btn btn-outline-success btn-sm" type="button">Edit Profile</button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">Unable to load profile details.</div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="settings-card">
                <div class="settings-card-header">
                    <div>
                        <h5 class="fw-bold mb-1">Appearance</h5>
                        <p class="mb-0 text-muted">Choose the interface theme for this browser.</p>
                    </div>
                </div>
                <div class="settings-card-body">
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="fw-semibold">Theme Mode</div>
                            <div class="text-muted small">Current preference is preserved automatically.</div>
                        </div>
                        <button class="btn btn-outline-success btn-sm" id="themeToggle" type="button" aria-label="Toggle theme">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-settings-search]').forEach(function (input) {
            input.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                const table = document.querySelector('[data-settings-table="' + this.getAttribute('data-settings-search') + '"]');
                if (!table) {
                    return;
                }

                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(function (row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(term) ? '' : 'none';
                });
            });
        });
    });
</script>

<style>
    .settings-page { animation: fadeUp .35s ease both; }
    .settings-shell { display: flex; flex-direction: column; gap: 1rem; }
    .settings-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
    .settings-card { background: var(--surface); border: 1px solid var(--border); border-radius: 18px; box-shadow: 0 12px 35px rgba(15, 157, 88, 0.08); overflow: hidden; }
    .settings-card-header { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 1rem 1.15rem; border-bottom: 1px solid var(--border); }
    .settings-card-body { padding: 1rem 1.15rem; }
    .settings-field { display: flex; flex-direction: column; gap: .25rem; padding: .75rem; border: 1px solid var(--border); border-radius: 12px; background: rgba(15, 157, 88, 0.04); }
    .settings-field-label { font-size: .8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: .04em; }
    .settings-search { min-width: 220px; }
    .empty-state { padding: .95rem; border: 1px dashed var(--border); border-radius: 12px; color: var(--text-muted); text-align: center; }
    .profile-summary { display: flex; align-items: center; gap: 1rem; }
    .profile-avatar { width: 54px; height: 54px; border-radius: 50%; display: grid; place-items: center; font-weight: 700; color: white; background: linear-gradient(135deg, var(--accent), #1a7f4c); flex-shrink: 0; }
    .table-responsive { max-height: 280px; overflow: auto; }
    .table thead th { position: sticky; top: 0; background: var(--surface); z-index: 1; }
    @media (max-width: 992px) {
        .settings-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 576px) {
        .settings-card-header { flex-direction: column; align-items: flex-start; }
        .settings-search { width: 100%; min-width: 0; }
        .profile-summary { flex-direction: column; align-items: flex-start; }
    }
</style>
<?= $this->endSection() ?>

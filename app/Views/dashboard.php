<?= view('partials/dashboard_header', ['pageTitle' => 'Dashboard']) ?>
<div class="app-shell">
    <?= view('partials/dashboard_sidebar', ['activeNav' => 'dashboard']) ?>
    <main class="main-panel">
        <?= view('partials/dashboard_topbar', ['employeeName' => $employeeName, 'employeeRole' => $employeeRole]) ?>
        <section class="content">
            <div class="welcome-card fade-in-up">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <p class="text-uppercase fw-semibold mb-2" style="letter-spacing:.2em; color:var(--primary);">Organization Overview</p>
                        <h2 class="fw-bold mb-2">Hello, <?= esc($firstName) ?> 👋</h2>
                        <p class="mb-0 text-muted"><?= esc($greeting) ?> — today is <?= esc($today) ?>. Here is a concise view of the organization’s current pulse.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <span class="badge rounded-pill px-3 py-2" style="background:rgba(15,157,88,.14); color:var(--primary-strong); font-weight:700;">Live Workforce Summary</span>
                    </div>
                </div>
            </div>

            <div class="summary-grid">
                <div class="summary-card fade-in-up">
                    <div class="icon"><i class="bi bi-people-fill"></i></div>
                    <div class="value"><?= esc($summary['total_employees']) ?></div>
                    <div class="label">Total Employees</div>
                </div>
                <div class="summary-card fade-in-up" style="animation-delay:.08s;">
                    <div class="icon"><i class="bi bi-building"></i></div>
                    <div class="value"><?= esc($summary['total_departments']) ?></div>
                    <div class="label">Total Departments</div>
                </div>
                <div class="summary-card fade-in-up" style="animation-delay:.16s;">
                    <div class="icon"><i class="bi bi-person-badge-fill"></i></div>
                    <div class="value"><?= esc($summary['total_designations']) ?></div>
                    <div class="label">Total Designations</div>
                </div>
                <div class="summary-card fade-in-up" style="animation-delay:.24s;">
                    <div class="icon"><i class="bi bi-person-check-fill"></i></div>
                    <div class="value"><?= esc($summary['active_employees']) ?></div>
                    <div class="label">Active Employees</div>
                </div>
            </div>
        </section>
    </main>
</div>
<?= view('partials/dashboard_footer') ?>

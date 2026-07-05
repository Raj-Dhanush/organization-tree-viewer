<aside class="sidebar" id="sidebar">
    <div class="brand">
        <img src="/LOGO.1jpg.jpg" alt="ELTRIVE Logo">
        <div>
            <span>ELTRIVE</span>
            <small>Reporting Portal</small>
        </div>
    </div>
    <nav class="d-flex flex-column">
        <a class="nav-link <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= esc(base_url('dashboard')) ?>"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
        <a class="nav-link <?= ($activeNav ?? '') === 'employee-directory' ? 'active' : '' ?>" href="<?= esc(base_url('employee-directory')) ?>"><i class="bi bi-people-fill"></i><span>Employee Directory</span></a>
        <a class="nav-link <?= ($activeNav ?? '') === 'organization-hierarchy' ? 'active' : '' ?>" href="<?= esc(base_url('organization-hierarchy')) ?>"><i class="bi bi-diagram-3-fill"></i><span>Organization Hierarchy</span></a>
        <a class="nav-link <?= ($activeNav ?? '') === 'reports' ? 'active' : '' ?>" href="<?= esc(base_url('reports')) ?>"><i class="bi bi-file-earmark-bar-graph-fill"></i><span>Reports</span></a>
        <a class="nav-link <?= ($activeNav ?? '') === 'settings' ? 'active' : '' ?>" href="<?= esc(base_url('settings')) ?>"><i class="bi bi-sliders"></i><span>Settings</span></a>
        <a class="nav-link" href="<?= esc(base_url('logout')) ?>"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </nav>
</aside>

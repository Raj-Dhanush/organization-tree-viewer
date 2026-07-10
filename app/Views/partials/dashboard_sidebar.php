<aside class="sidebar" id="sidebar">
    <div class="brand">
        <img src="/LOGO.1jpg.jpg" alt="ELTRIVE Logo">
        <div>
            <span>ELTRIVE</span>
            <small>Organization Reporting Portal</small>
        </div>
    </div>
    <nav class="d-flex flex-column">
        <a class="nav-link <?= ($activeNav ?? '') === 'organization-hierarchy' ? 'active' : '' ?>" href="<?= esc(base_url('organization-hierarchy')) ?>"><i class="bi bi-diagram-3-fill"></i><span>Organization Hierarchy</span></a>
        <a class="nav-link" href="<?= esc(base_url('logout')) ?>"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </nav>
</aside>

<header class="topbar">
    <div class="topbar-left">
        <button class="btn-icon" id="sidebarToggle" type="button" aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
        <h1 class="page-title">Dashboard</h1>
    </div>
    <div class="topbar-right">
        <button class="btn-icon" id="themeToggle" type="button" aria-label="Toggle theme"><i class="bi bi-moon-stars-fill"></i></button>
        <div class="profile-pill">
            <div>
                <div class="fw-semibold profile-name"><?= esc($employeeName ?? trim((session()->get('first_name') ?? '') . ' ' . (session()->get('last_name') ?? '')) ?: '') ?></div>
                <div class="small role-text"><?= esc($employeeRole ?? '') ?></div>
            </div>
            <div class="dropdown">
                <button class="btn btn-link p-0 text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-chevron-down"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/logout">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>

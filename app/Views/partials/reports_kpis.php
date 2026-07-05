<div class="reports-kpis">
    <div class="summary-card reports-card">
        <div class="icon"><i class="bi bi-people-fill"></i></div>
        <div class="value"><?= esc($summary['total_employees'] ?? 0) ?></div>
        <div class="label">Total Employees</div>
    </div>
    <div class="summary-card reports-card">
        <div class="icon"><i class="bi bi-person-check-fill"></i></div>
        <div class="value"><?= esc($summary['active_employees'] ?? 0) ?></div>
        <div class="label">Active Employees</div>
    </div>
    <div class="summary-card reports-card">
        <div class="icon"><i class="bi bi-diagram-3-fill"></i></div>
        <div class="value"><?= esc($summary['departments'] ?? 0) ?></div>
        <div class="label">Departments</div>
    </div>
    <div class="summary-card reports-card">
        <div class="icon"><i class="bi bi-award-fill"></i></div>
        <div class="value"><?= esc($summary['designations'] ?? 0) ?></div>
        <div class="label">Designations</div>
    </div>
    <div class="summary-card reports-card">
        <div class="icon"><i class="bi bi-building"></i></div>
        <div class="value"><?= esc($summary['branches'] ?? 0) ?></div>
        <div class="label">Branches</div>
    </div>
</div>

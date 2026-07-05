<form method="get" class="reports-filters">
    <div class="reports-filter-grid">
        <div class="reports-form-group">
            <label>Search</label>
            <input type="text" name="search" class="form-control" placeholder="Name, email, code" value="<?= esc($filters['search'] ?? '') ?>">
        </div>
        <div class="reports-form-group">
            <label>Department</label>
            <select name="department" class="form-select">
                <option value="">All Departments</option>
                <?php foreach ($filterOptions['departments'] as $dept): ?>
                    <option value="<?= esc($dept['id']) ?>" <?= ($filters['department'] ?? '') == $dept['id'] ? 'selected' : '' ?>><?= esc($dept['department_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="reports-form-group">
            <label>Branch</label>
            <select name="branch" class="form-select">
                <option value="">All Branches</option>
                <?php foreach ($filterOptions['branches'] as $branch): ?>
                    <option value="<?= esc($branch['id']) ?>" <?= ($filters['branch'] ?? '') == $branch['id'] ? 'selected' : '' ?>><?= esc($branch['branch_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="reports-form-group">
            <label>Designation</label>
            <select name="designation" class="form-select">
                <option value="">All Designations</option>
                <?php foreach ($filterOptions['designations'] as $designation): ?>
                    <option value="<?= esc($designation['id']) ?>" <?= ($filters['designation'] ?? '') == $designation['id'] ? 'selected' : '' ?>><?= esc($designation['designation_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="reports-form-group">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="Confirmed" <?= ($filters['status'] ?? '') === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                <option value="Inactive" <?= ($filters['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <div class="reports-form-group">
            <label>From</label>
            <input type="date" name="from_date" class="form-control" value="<?= esc($filters['from_date'] ?? '') ?>">
        </div>
        <div class="reports-form-group">
            <label>To</label>
            <input type="date" name="to_date" class="form-control" value="<?= esc($filters['to_date'] ?? '') ?>">
        </div>
    </div>
    <div class="reports-actions">
        <button class="btn btn-primary">Apply Filters</button>
        <a class="btn btn-outline-secondary" href="<?= esc(base_url('reports')) ?>">Reset</a>
        <a class="btn btn-outline-primary" href="<?= esc(base_url('reports/export-pdf?' . http_build_query($filters))) ?>">Export PDF</a>
        <a class="btn btn-outline-success" href="<?= esc(base_url('reports/export-excel?' . http_build_query($filters))) ?>">Export Excel</a>
    </div>
</form>

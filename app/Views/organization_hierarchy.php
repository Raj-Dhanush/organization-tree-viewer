<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12">
        <div class="card hierarchy-shell border-0 overflow-hidden">
            <div class="hierarchy-page-header">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3">
                    <div>
                        <p class="text-uppercase fw-semibold mb-2 hierarchy-page-label">Organization</p>
                        <h3 class="fw-bold mb-1 hierarchy-page-title">Organization Hierarchy</h3>
                        <p class="mb-0 hierarchy-page-subtitle">Explore the current reporting structure and navigate to any employee profile.</p>
                    </div>
                </div>
            </div>

            <form method="get" class="hierarchy-toolbar">
                <div>
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Employee name or code" value="<?= esc($filters['search'] ?? '') ?>">
                </div>
                <div>
                    <label class="form-label">Department</label>
                    <select name="department" class="form-select">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= esc($dept['id']) ?>" <?= ($filters['department'] ?? '') == $dept['id'] ? 'selected' : '' ?>><?= esc($dept['department_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <button class="btn btn-primary w-100">Apply Filters</button>
                </div>
            </form>

            <div class="hierarchy-tree">
                <?php if (!empty($tree)): ?>
                    <?php foreach ($tree as $node): ?>
                        <?= view('partials/organization_hierarchy_node', ['node' => $node]) ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="hierarchy-empty-state">No employees found for the selected filters.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

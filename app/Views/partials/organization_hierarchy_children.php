<?php foreach ($employees as $employee): ?>
    <div class="org-branch">
        <div class="org-node">
            <div class="org-card">
                <div class="org-avatar" aria-hidden="true">
                    <?php if (!empty($employee['upload_photo']) && (preg_match('#^https?://#i', $employee['upload_photo']) || is_file(FCPATH . ltrim($employee['upload_photo'], '/')))) : ?>
                        <img src="<?= esc($employee['upload_photo'] && preg_match('#^https?://#i', $employee['upload_photo']) ? $employee['upload_photo'] : base_url($employee['upload_photo'])) ?>" alt="<?= esc($employee['full_name']) ?>">
                    <?php else: ?>
                        <?= esc($employee['avatar_initials'] ?? '??') ?>
                    <?php endif; ?>
                </div>
                <div class="org-card-body">
                    <h5 class="org-name"><?= esc($employee['full_name']) ?></h5>
                    <p class="org-designation"><?= esc($employee['designation_name'] ?? '—') ?></p>
                    <div class="org-meta"><?= esc($employee['department_name'] ?? '—') ?></div>
                </div>
            </div>

            <?php if (!empty($employee['has_direct_reports']) && !empty($employee['id'])): ?>
                <button class="org-toggle" type="button" data-employee-id="<?= esc($employee['id']) ?>" data-expanded="false" aria-expanded="false" aria-controls="org-children-<?= esc($employee['id']) ?>">
                    <span class="org-toggle-icon">+</span>
                </button>

                <div class="org-children" id="org-children-<?= esc($employee['id']) ?>" data-loaded="false"></div>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

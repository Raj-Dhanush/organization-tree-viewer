<?php $hasChildren = !empty($node['children']); ?>
<div class="hierarchy-node">
    <div class="hierarchy-card">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-3">
                <?php
                $photoPath = $node['upload_photo'] ?? '';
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
                    <img src="<?= esc($photoPath && preg_match('#^https?://#i', $photoPath) ? $photoPath : base_url($photoPath)) ?>" alt="<?= esc($node['full_name']) ?>" class="hierarchy-avatar">
                <?php else: ?>
                    <img src="<?= esc(base_url('assets/default-avatar.svg')) ?>" alt="Default avatar" class="hierarchy-avatar">
                <?php endif; ?>
                <div class="hierarchy-info">
                    <div class="hierarchy-name"><?= esc($node['full_name']) ?></div>
                    <div class="hierarchy-code"><?= esc($node['employee_code']) ?></div>
                    <div class="hierarchy-meta"><?= esc($node['designation_name'] ?? '—') ?> · <?= esc($node['department_name'] ?? '—') ?></div>
                </div>
            </div>
            <div class="hierarchy-actions">
                <?php if ($hasChildren): ?>
                    <button class="btn btn-sm btn-outline-secondary toggle-btn" type="button" data-target="<?= esc($node['id']) ?>">Collapse</button>
                <?php endif; ?>
                <a href="<?= esc(base_url('employee-profile/' . $node['id'])) ?>" class="btn btn-sm btn-outline-primary">View</a>
            </div>
        </div>
    </div>
    <?php if ($hasChildren): ?>
        <div class="hierarchy-children" id="hierarchy-<?= esc($node['id']) ?>">
            <?php foreach ($node['children'] as $child): ?>
                <?= view('partials/organization_hierarchy_node', ['node' => $child]) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

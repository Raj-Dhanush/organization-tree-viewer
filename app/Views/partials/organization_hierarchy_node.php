<?php
$sourceChildren = is_array($node['children'] ?? null) ? $node['children'] : [];
$hasChildren = !empty($sourceChildren);
$isRoot = !empty($isRoot);
$nodeId = 'org-node-' . ($node['id'] ?? uniqid());
$photoPath = $node['upload_photo'] ?? '';
$hasPhoto = !empty($photoPath);
$photoExists = false;
$displayChildren = $sourceChildren;

if (!empty($displayChildren)) {
    $leafChildren = [];
    $parentChildren = [];

    foreach ($displayChildren as $child) {
        if (!empty($child['children'])) {
            $parentChildren[] = $child;
        } else {
            $leafChildren[] = $child;
        }
    }

    $displayChildren = array_merge($leafChildren, $parentChildren);
}

if ($hasPhoto) {
    if (preg_match('#^https?://#i', $photoPath)) {
        $photoExists = true;
    } else {
        $photoExists = is_file(FCPATH . ltrim($photoPath, '/'));
    }
}
?>
<div class="org-branch" data-node-id="<?= esc($node['id'] ?? '') ?>">
    <div class="org-node">
        <div class="org-card <?= $isRoot ? 'org-card-root' : '' ?>">
            <div class="org-avatar" aria-hidden="true">
                <?php if ($photoExists): ?>
                    <img src="<?= esc($photoPath && preg_match('#^https?://#i', $photoPath) ? $photoPath : base_url($photoPath)) ?>" alt="<?= esc($node['full_name'] ?? 'Employee avatar') ?>">
                <?php else: ?>
                    <?= esc($node['avatar_initials'] ?? '??') ?>
                <?php endif; ?>
            </div>
            <div class="org-card-body">
                <h5 class="org-name"><?= esc($node['full_name'] ?? 'Unknown Employee') ?></h5>
                <p class="org-designation"><?= esc($node['designation_name'] ?? '—') ?></p>
                <div class="org-meta"><?= esc($node['department_name'] ?? '—') ?></div>
                <?php if (!empty($node['hierarchy_warning'])): ?>
                    <div class="org-warning"><?= esc($node['hierarchy_warning']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($hasChildren): ?>
            <button class="org-toggle" type="button" data-employee-id="<?= esc($node['id'] ?? '') ?>" data-expanded="false" aria-expanded="false" aria-controls="org-children-<?= esc($node['id'] ?? '') ?>">
                <span class="org-toggle-icon">+</span>
            </button>
        <?php endif; ?>
    </div>

    <?php if ($hasChildren): ?>
        <div class="org-children is-collapsed" id="org-children-<?= esc($node['id'] ?? '') ?>" data-source-child-count="<?= esc((string) count($sourceChildren)) ?>" data-rendered-child-count="<?= esc((string) count($displayChildren)) ?>">
            <div class="org-children-inner">
                <?php foreach ($displayChildren as $child): ?>
                    <?= view('partials/organization_hierarchy_node', ['node' => $child]) ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

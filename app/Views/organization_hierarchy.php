<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="full-page-hierarchy">
    <div class="hierarchy-shell">
        <div class="hierarchy-page-header">
            <p class="text-uppercase fw-semibold mb-2 hierarchy-page-label">Organization</p>
            <h3 class="fw-bold mb-1 hierarchy-page-title">Organization Hierarchy</h3>
            <p class="mb-0 hierarchy-page-subtitle">Expand each leader to reveal their direct reports in the organization chart.</p>
        </div>

        <?php if (!empty($hierarchyIssues['circular_references'])): ?>
            <div class="hierarchy-alert">
                Circular reporting references were detected and separated so every employee appears once.
            </div>
        <?php endif; ?>

        <div class="hierarchy-tree-shell">
            <?php if (!empty($rootEmployees) && $companyId > 0): ?>
                <div class="hierarchy-root-row">
                    <?php foreach ($rootEmployees as $rootEmployee): ?>
                        <?= view('partials/organization_hierarchy_node', ['node' => $rootEmployee, 'isRoot' => true]) ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="hierarchy-empty-state">
                    <?= $companyId > 0 ? 'No employee hierarchy was found for the selected company.' : 'Select a company to view its organization hierarchy.' ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .full-page-hierarchy {
        width: 100%;
        min-height: calc(100vh - 120px);
    }

    .hierarchy-shell {
        background: linear-gradient(135deg, rgba(255,255,255,0.04) 0%, rgba(255,255,255,0.08) 100%);
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 22px 52px rgba(0, 0, 0, 0.22);
        min-height: 100%;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.05);
        overflow: visible;
    }

    html[data-theme='dark'] .hierarchy-shell {
        background: linear-gradient(135deg, rgba(15, 27, 45, 0.92) 0%, rgba(15, 27, 45, 0.98) 100%);
        border-color: rgba(255,255,255,0.08);
    }

    .hierarchy-page-label {
        color: var(--text-muted);
        letter-spacing: 0.2em;
        font-size: 0.82rem;
    }

    .hierarchy-page-title {
        color: var(--text);
        font-size: 1.55rem;
    }

    .hierarchy-page-subtitle {
        color: var(--text-muted);
        max-width: 800px;
    }

    .hierarchy-tree-shell {
        padding-top: 1.25rem;
        padding-bottom: 1.1rem;
        overflow: visible;
        max-width: 100%;
    }

    .hierarchy-root-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: flex-start;
        gap: 2.25rem;
        padding-bottom: 1rem;
        overflow: visible;
        max-width: 100%;
    }

    .org-branch {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        flex: 0 1 auto;
        width: max-content;
        max-width: 100%;
        min-width: 280px;
    }

    .org-node {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        width: 280px;
        z-index: 1;
    }

    .org-card {
        width: 100%;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 1.1rem 1.15rem;
        display: flex;
        align-items: center;
        gap: 0.95rem;
        box-shadow: 0 18px 38px rgba(0, 0, 0, 0.12);
        transition: transform 250ms ease, box-shadow 250ms ease, border-color 250ms ease, background-color 250ms ease;
    }

    .org-card:hover {
        transform: translateY(-2px) scale(1.01);
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.18);
        border-color: rgba(81, 103, 246, 0.2);
    }

    .org-card-root {
        padding: 1.2rem 1.3rem;
    }

    .org-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        overflow: hidden;
        background: linear-gradient(135deg, #5167f6 0%, #8c63ff 100%);
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
        box-shadow: inset 0 0 0 4px rgba(255, 255, 255, 0.24);
    }

    .org-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .org-card-body {
        min-width: 0;
        flex: 1;
    }

    .org-name {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: var(--text);
        line-height: 1.3;
        word-break: break-word;
    }

    .org-designation {
        margin: 0.18rem 0 0;
        font-size: 0.92rem;
        color: var(--text-muted);
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .org-meta {
        margin-top: 0.3rem;
        font-size: 0.82rem;
        color: var(--text-muted);
        overflow-wrap: anywhere;
    }

    .org-warning {
        margin-top: 0.55rem;
        font-size: 0.74rem;
        line-height: 1.3;
        color: #9a5b00;
        background: rgba(255, 193, 7, 0.16);
        border: 1px solid rgba(255, 193, 7, 0.28);
        border-radius: 8px;
        padding: 0.4rem 0.5rem;
    }

    .org-toggle {
        margin-top: 0.8rem;
        width: 44px;
        height: 44px;
        border: none;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #5167f6 0%, #7389ff 100%);
        color: #fff;
        font-size: 1.05rem;
        font-weight: 800;
        box-shadow: 0 12px 24px rgba(81, 103, 246, 0.26);
        cursor: pointer;
        transition: transform 220ms ease, box-shadow 220ms ease, background-color 220ms ease;
    }

    .org-toggle:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 14px 28px rgba(81, 103, 246, 0.32);
    }

    .org-toggle:focus-visible {
        outline: 2px solid #5167f6;
        outline-offset: 3px;
    }

    .org-toggle-icon {
        display: inline-block;
        transition: transform 220ms ease, opacity 180ms ease;
        line-height: 1;
    }

    .org-toggle[aria-expanded="true"] .org-toggle-icon {
        transform: rotate(90deg);
    }

    .org-children {
        display: grid;
        grid-template-rows: 1fr;
        width: max-content;
        max-width: calc(100vw - 3rem);
        position: relative;
        margin-top: 1.15rem;
        opacity: 1;
        transform: translateY(0);
        transition: grid-template-rows 300ms ease, opacity 260ms ease, transform 260ms ease, margin-top 260ms ease;
    }

    .org-children.is-collapsed {
        grid-template-rows: 0fr;
        opacity: 0;
        transform: translateY(-10px);
        margin-top: 0;
        pointer-events: none;
    }

    .org-children-inner {
        min-height: 0;
        overflow: visible;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: flex-start;
        gap: 2rem 1.5rem;
        padding-top: 2.9rem;
        position: relative;
        width: 100%;
        max-width: calc(100vw - 3rem);
    }

    .org-children.is-collapsed .org-children-inner {
        overflow: hidden;
        visibility: hidden;
    }

    .org-children-inner::before {
        content: "";
        position: absolute;
        left: 50%;
        top: 0;
        width: 2px;
        height: 2rem;
        transform: translateX(-50%);
        background: linear-gradient(180deg, rgba(81, 103, 246, 0.35) 0%, rgba(81, 103, 246, 0.12) 100%);
    }

    .org-children-inner::after {
        content: "";
        position: absolute;
        left: 140px;
        right: 140px;
        top: 2rem;
        height: 1px;
        background: linear-gradient(90deg, rgba(81, 103, 246, 0.18), rgba(81, 103, 246, 0.08));
    }

    .hierarchy-root-row > .org-branch::before {
        display: none;
    }

    .org-children-inner > .org-branch::before {
        content: "";
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 2.9rem;
        background: linear-gradient(180deg, rgba(81, 103, 246, 0.35) 0%, rgba(81, 103, 246, 0.12) 100%);
    }

    .org-children-inner > .org-branch {
        flex: 0 1 auto;
    }

    .hierarchy-empty-state {
        text-align: center;
        padding: 2rem;
        color: var(--text-muted);
        background: rgba(255,255,255,0.08);
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.08);
    }

    .hierarchy-alert {
        margin-top: 1rem;
        padding: 0.8rem 1rem;
        color: #9a5b00;
        background: rgba(255, 193, 7, 0.16);
        border: 1px solid rgba(255, 193, 7, 0.28);
        border-radius: 8px;
    }

    @media (max-width: 980px) {
        .hierarchy-root-row, .org-children-inner {
            justify-content: center;
        }

        .org-children-inner {
            gap: 1rem;
        }
    }

    @media (max-width: 768px) {
        .hierarchy-shell {
            padding: 1rem;
        }

        .org-card {
            width: 100%;
            padding: 0.95rem;
        }

        .org-avatar {
            width: 56px;
            height: 56px;
        }

        .org-node {
            width: min(280px, calc(100vw - 3rem));
        }

        .org-branch,
        .org-children {
            max-width: calc(100vw - 2rem);
            min-width: min(280px, calc(100vw - 3rem));
        }

        .org-children-inner {
            gap: 1rem;
            padding-top: 2.4rem;
            width: 100%;
        }

        .org-children-inner::after {
            left: 50%;
            right: auto;
            width: 1px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('click', function (event) {
            const toggleButton = event.target.closest('.org-toggle');
            if (!toggleButton) {
                return;
            }

            event.preventDefault();

            const employeeId = toggleButton.getAttribute('data-employee-id') || toggleButton.getAttribute('data-target');
            const container = document.getElementById('org-children-' + employeeId);
            const toggleIcon = toggleButton.querySelector('.org-toggle-icon');

            if (!container || !toggleIcon) {
                return;
            }

            const isExpanded = toggleButton.getAttribute('data-expanded') === 'true';

            if (isExpanded) {
                container.classList.add('is-collapsed');
                toggleButton.setAttribute('data-expanded', 'false');
                toggleButton.setAttribute('aria-expanded', 'false');
                toggleIcon.textContent = '+';
                return;
            }

            container.classList.remove('is-collapsed');
            toggleButton.setAttribute('data-expanded', 'true');
            toggleButton.setAttribute('aria-expanded', 'true');
            toggleIcon.textContent = '−';
        });
    });
</script>
<?= $this->endSection() ?>

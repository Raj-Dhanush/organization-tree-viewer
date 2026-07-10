<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="full-page-hierarchy">
    <div class="hierarchy-shell">
        <div class="hierarchy-page-header">
            <p class="text-uppercase fw-semibold mb-2 hierarchy-page-label">Organization</p>
            <h3 class="fw-bold mb-1 hierarchy-page-title">Organization Hierarchy</h3>
            <p class="mb-0 hierarchy-page-subtitle">Expand each leader to reveal their direct reports in a professional organization chart.</p>
        </div>

        <div class="hierarchy-tree-shell">
            <?php if (!empty($rootEmployees)): ?>
                <div class="hierarchy-root-row">
                    <?php foreach ($rootEmployees as $rootEmployee): ?>
                        <div class="org-branch">
                            <div class="org-node">
                                <div class="org-card org-card-root">
                                    <div class="org-avatar" aria-hidden="true">
                                        <?php if (!empty($rootEmployee['upload_photo']) && (preg_match('#^https?://#i', $rootEmployee['upload_photo']) || is_file(FCPATH . ltrim($rootEmployee['upload_photo'], '/')))) : ?>
                                            <img src="<?= esc($rootEmployee['upload_photo'] && preg_match('#^https?://#i', $rootEmployee['upload_photo']) ? $rootEmployee['upload_photo'] : base_url($rootEmployee['upload_photo'])) ?>" alt="<?= esc($rootEmployee['full_name']) ?>">
                                        <?php else: ?>
                                            <?= esc($rootEmployee['avatar_initials'] ?? '??') ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="org-card-body">
                                        <h5 class="org-name"><?= esc($rootEmployee['full_name']) ?></h5>
                                        <p class="org-designation"><?= esc($rootEmployee['designation_name'] ?? '—') ?></p>
                                        <div class="org-meta"><?= esc($rootEmployee['department_name'] ?? '—') ?></div>
                                    </div>
                                </div>

                                <?php if (!empty($rootEmployee['has_direct_reports'])): ?>
                                    <button class="org-toggle" type="button" data-employee-id="<?= esc($rootEmployee['id']) ?>" data-expanded="false" aria-expanded="false" aria-controls="org-children-<?= esc($rootEmployee['id']) ?>">
                                        <span class="org-toggle-icon">+</span>
                                    </button>
                                <?php endif; ?>

                                <div class="org-children" id="org-children-<?= esc($rootEmployee['id']) ?>" data-loaded="false"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="hierarchy-empty-state">No employee hierarchy was found for the selected company.</div>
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
        border-radius: 1.5rem;
        padding: 1.5rem;
        box-shadow: 0 22px 52px rgba(0, 0, 0, 0.22);
        min-height: 100%;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.05);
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
        overflow-x: auto;
        padding-bottom: 1.1rem;
    }

    .hierarchy-root-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1.5rem;
        padding-bottom: 1rem;
    }

    .org-branch {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        width: 100%;
        max-width: 360px;
    }

    .org-node {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        width: 100%;
    }

    .org-card {
        width: min(100%, 100%);
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1.35rem;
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
        width: min(360px, 100%);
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
    }

    .org-meta {
        margin-top: 0.3rem;
        font-size: 0.82rem;
        color: var(--text-muted);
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
    }

    .org-toggle[aria-expanded="true"] .org-toggle-icon {
        transform: rotate(180deg);
    }

    .org-children {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1.2rem;
        position: relative;
        padding-top: 1.4rem;
        margin-top: 0.4rem;
        overflow: hidden;
        opacity: 1;
        transition: opacity 280ms ease, transform 280ms ease;
    }

    .org-children.fade-enter {
        opacity: 0;
        transform: translateY(-8px);
    }

    .org-children.fade-enter-active {
        opacity: 1;
        transform: translateY(0);
    }

    .org-children::before {
        content: "";
        position: absolute;
        left: 50%;
        top: 0;
        width: 2px;
        height: 1.15rem;
        transform: translateX(-50%);
        background: linear-gradient(180deg, rgba(81, 103, 246, 0.35) 0%, rgba(81, 103, 246, 0.12) 100%);
    }

    .org-children > .org-branch {
        min-width: 250px;
        flex: 0 1 260px;
    }

    .org-branch + .org-branch {
        margin-top: 0.95rem;
    }

    .hierarchy-empty-state {
        text-align: center;
        padding: 2rem;
        color: var(--text-muted);
        background: rgba(255,255,255,0.08);
        border-radius: 1rem;
        border: 1px solid rgba(255,255,255,0.08);
    }

    @media (max-width: 980px) {
        .hierarchy-root-row, .org-children {
            justify-content: center;
        }

        .org-children {
            gap: 1rem;
            padding-top: 1rem;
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

        .org-children {
            flex-direction: column;
            align-items: center;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const childrenUrl = '<?= esc(base_url('organization-hierarchy/children')) ?>';
        const companyId = '<?= esc((string) ($companyId ?? 1)) ?>';

        document.addEventListener('click', function (event) {
            const toggleButton = event.target.closest('.org-toggle');
            if (!toggleButton) {
                return;
            }

            event.preventDefault();

            const employeeId = toggleButton.getAttribute('data-employee-id');
            const container = document.getElementById('org-children-' + employeeId);
            const toggleIcon = toggleButton.querySelector('.org-toggle-icon');

            if (!container || !toggleIcon) {
                return;
            }

            const isExpanded = toggleButton.getAttribute('data-expanded') === 'true';

            if (isExpanded) {
                container.classList.remove('show');
                toggleButton.setAttribute('data-expanded', 'false');
                toggleButton.setAttribute('aria-expanded', 'false');
                toggleIcon.textContent = '+';

                window.setTimeout(() => {
                    container.innerHTML = '';
                    container.style.display = 'none';
                    container.setAttribute('data-loaded', 'false');
                }, 260);
                return;
            }

            container.innerHTML = '<div class="text-muted py-3">Loading...</div>';
            container.style.display = 'flex';
            container.classList.add('fade-enter');

            const requestUrl = new URL(childrenUrl, window.location.origin);
            requestUrl.searchParams.set('employee_id', employeeId);
            requestUrl.searchParams.set('company_id', companyId);

            fetch(requestUrl.toString())
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Request failed');
                    }

                    return response.text();
                })
                .then(function (html) {
                    if (!html || !html.trim()) {
                        container.innerHTML = '';
                        container.setAttribute('data-loaded', 'false');
                        toggleButton.setAttribute('data-expanded', 'false');
                        toggleButton.setAttribute('aria-expanded', 'false');
                        toggleButton.style.display = 'none';
                        toggleIcon.textContent = '+';
                        return;
                    }

                    container.innerHTML = html;
                    container.setAttribute('data-loaded', 'true');
                    toggleButton.setAttribute('data-expanded', 'true');
                    toggleButton.setAttribute('aria-expanded', 'true');
                    toggleIcon.textContent = '−';
                    container.classList.remove('fade-enter');
                    container.classList.add('show');
                })
                .catch(function () {
                    container.innerHTML = '<div class="text-muted py-3">Unable to load employees.</div>';
                    container.setAttribute('data-loaded', 'false');
                    toggleButton.setAttribute('data-expanded', 'false');
                    toggleButton.setAttribute('aria-expanded', 'false');
                    toggleIcon.textContent = '+';
                });
        });
    });
</script>
<?= $this->endSection() ?>

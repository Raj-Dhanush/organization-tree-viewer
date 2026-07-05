<?= view('partials/dashboard_header', ['pageTitle' => $pageTitle ?? 'Dashboard']) ?>
<div class="app-shell">
    <?= view('partials/dashboard_sidebar', ['activeNav' => $activeNav ?? 'dashboard']) ?>
    <main class="main-panel">
        <?= view('partials/dashboard_topbar', ['employeeName' => $employeeName ?? trim((session()->get('first_name') ?? '') . ' ' . (session()->get('last_name') ?? '')), 'employeeRole' => $employeeRole ?? '', 'pageTitle' => $pageTitle ?? 'Dashboard']) ?>
        <section class="content">
            <?= $this->renderSection('content') ?>
        </section>
    </main>
</div>
<?= view('partials/dashboard_footer') ?>

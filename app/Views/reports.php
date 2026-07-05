<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="reports-page">
    <div class="reports-shell">
        <div class="reports-header">
            <div>
                <p class="text-uppercase fw-semibold mb-2 reports-header-label">Analytics</p>
                <h3 class="fw-bold mb-1 reports-header-title">Reports</h3>
                <p class="mb-0 reports-header-subtitle">Live workforce insights from the organization database.</p>
            </div>
        </div>

        <div id="reportsLoader" class="reports-loader">
            <div class="reports-spinner"></div>
            <span>Loading reports…</span>
        </div>

        <?= view('partials/reports_filters', ['filters' => $filters, 'filterOptions' => $filterOptions]) ?>
        <?= view('partials/reports_kpis', ['summary' => $summary]) ?>
        <?= view('partials/reports_charts', ['chartData' => $chartData]) ?>
        <?= view('partials/reports_table', ['rows' => $rows, 'filters' => $filters]) ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loader = document.getElementById('reportsLoader');
        if (loader) {
            setTimeout(function () {
                loader.classList.add('is-hidden');
            }, 220);
        }

        const departmentLabels = <?= json_encode(array_map(function ($row) { return $row['department_name'] ?: 'Unknown'; }, $chartData['department'] ?? [])) ?>;
        const departmentValues = <?= json_encode(array_map(function ($row) { return (int) ($row['total'] ?? 0); }, $chartData['department'] ?? [])) ?>;
        const designationLabels = <?= json_encode(array_map(function ($row) { return $row['designation_name'] ?: 'Unknown'; }, $chartData['designation'] ?? [])) ?>;
        const designationValues = <?= json_encode(array_map(function ($row) { return (int) ($row['total'] ?? 0); }, $chartData['designation'] ?? [])) ?>;
        const branchLabels = <?= json_encode(array_map(function ($row) { return $row['branch_name'] ?: 'Unknown'; }, $chartData['branch'] ?? [])) ?>;
        const branchValues = <?= json_encode(array_map(function ($row) { return (int) ($row['total'] ?? 0); }, $chartData['branch'] ?? [])) ?>;
        const statusLabels = ['Active', 'Inactive'];
        const statusValues = [<?= (int) ($chartData['status']['active'] ?? 0) ?>, <?= (int) ($chartData['status']['inactive'] ?? 0) ?>];

        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: getComputedStyle(document.documentElement).getPropertyValue('--text').trim() || '#0f172a' } }
            },
            scales: {
                x: { ticks: { color: getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#64748b' } },
                y: { ticks: { color: getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#64748b' }, beginAtZero: true }
            }
        };

        if (document.getElementById('deptChart') && departmentLabels.length) {
            new Chart(document.getElementById('deptChart'), { type: 'bar', data: { labels: departmentLabels, datasets: [{ label: 'Employees', data: departmentValues, backgroundColor: 'rgba(15, 157, 88, 0.75)', borderColor: '#0f9d58', borderWidth: 1 }] }, options: chartOptions });
        }
        if (document.getElementById('designationChart') && designationLabels.length) {
            new Chart(document.getElementById('designationChart'), { type: 'bar', data: { labels: designationLabels, datasets: [{ label: 'Employees', data: designationValues, backgroundColor: 'rgba(36, 177, 74, 0.7)', borderColor: '#24b14a', borderWidth: 1 }] }, options: chartOptions });
        }
        if (document.getElementById('branchChart') && branchLabels.length) {
            new Chart(document.getElementById('branchChart'), { type: 'doughnut', data: { labels: branchLabels, datasets: [{ data: branchValues, backgroundColor: ['#0f9d58', '#24b14a', '#57c46f', '#a8e2b8', '#1c8a3a', '#0b7a40'] }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { color: getComputedStyle(document.documentElement).getPropertyValue('--text').trim() || '#0f172a' } } } } });
        }
        if (document.getElementById('statusChart')) {
            new Chart(document.getElementById('statusChart'), { type: 'pie', data: { labels: statusLabels, datasets: [{ data: statusValues, backgroundColor: ['#0f9d58', '#94a3b8'] }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { color: getComputedStyle(document.documentElement).getPropertyValue('--text').trim() || '#0f172a' } } } } });
        }
        if (document.getElementById('joiningsChart')) {
            const joiningLabels = <?= json_encode(array_map(function ($row) { return !empty($row['doj']) ? date('M d', strtotime($row['doj'])) : '—'; }, $chartData['recent_joinings'] ?? [])) ?>;
            const joiningValues = <?= json_encode(array_map(function ($row) { return 1; }, $chartData['recent_joinings'] ?? [])) ?>;
            new Chart(document.getElementById('joiningsChart'), { type: 'line', data: { labels: joiningLabels, datasets: [{ label: 'Recent Joinings', data: joiningValues, fill: false, tension: 0.3, borderColor: '#0f9d58', backgroundColor: 'rgba(15,157,88,.2)' }] }, options: chartOptions });
        }
    });
</script>
<?= $this->endSection() ?>

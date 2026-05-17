<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Kunjungan situs (7 hari)</p>
            <p class="mt-1 text-3xl font-bold text-orange-500"><?= esc((string) ($stats['total7'] ?? 0)) ?></p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Kunjungan situs (30 hari)</p>
            <p class="mt-1 text-3xl font-bold text-orange-500"><?= esc((string) ($stats['total30'] ?? 0)) ?></p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Halaman donasi (7 hari)</p>
            <p class="mt-1 text-3xl font-bold text-red-500"><?= esc((string) ($stats['donation7'] ?? 0)) ?></p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Halaman donasi (30 hari)</p>
            <p class="mt-1 text-3xl font-bold text-red-500"><?= esc((string) ($stats['donation30'] ?? 0)) ?></p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Traffic pengunjung website</h2>
            <p class="mt-1 text-sm text-slate-500">30 hari terakhir (halaman utama, program, artikel, kontak)</p>
            <div class="mt-4 h-64">
                <canvas id="chart-site-traffic" class="h-full w-full" aria-label="Grafik traffic situs"></canvas>
            </div>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Traffic halaman donasi</h2>
            <p class="mt-1 text-sm text-slate-500">30 hari terakhir</p>
            <div class="mt-4 h-64">
                <canvas id="chart-donation-traffic" class="h-full w-full" aria-label="Grafik traffic donasi"></canvas>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900">Traffic per artikel</h2>
        <p class="mt-1 text-sm text-slate-500">Kunjungan halaman detail artikel (30 hari)</p>
        <?php if (empty($stats['articleViews'])): ?>
            <p class="mt-6 text-sm text-slate-500">Belum ada data kunjungan artikel.</p>
        <?php else: ?>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="py-2 pr-4 font-semibold">Artikel</th>
                            <th class="py-2 font-semibold">Kunjungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['articleViews'] as $row): ?>
                            <tr class="border-b border-slate-100">
                                <td class="py-3 pr-4 font-medium text-slate-800"><?= esc($row['title'] ?? '-') ?></td>
                                <td class="py-3 font-bold text-orange-600"><?= esc((string) ($row['views'] ?? 0)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(() => {
    const site = <?= json_encode($stats['dailySite'] ?? ['labels' => [], 'values' => []], JSON_UNESCAPED_UNICODE) ?>;
    const donation = <?= json_encode($stats['dailyDonation'] ?? ['labels' => [], 'values' => []], JSON_UNESCAPED_UNICODE) ?>;

    const common = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { precision: 0 } },
        },
    };

    const siteEl = document.getElementById('chart-site-traffic');
    if (siteEl) {
        new Chart(siteEl, {
            type: 'line',
            data: {
                labels: site.labels,
                datasets: [{
                    label: 'Kunjungan',
                    data: site.values,
                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249,115,22,0.15)',
                    fill: true,
                    tension: 0.35,
                }],
            },
            options: common,
        });
    }

    const donationEl = document.getElementById('chart-donation-traffic');
    if (donationEl) {
        new Chart(donationEl, {
            type: 'bar',
            data: {
                labels: donation.labels,
                datasets: [{
                    label: 'Kunjungan',
                    data: donation.values,
                    backgroundColor: 'rgba(239,68,68,0.75)',
                    borderRadius: 6,
                }],
            },
            options: common,
        });
    }
})();
</script>
<?= $this->endSection() ?>

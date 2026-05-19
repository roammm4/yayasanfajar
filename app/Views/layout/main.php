<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#fff7ed">
    <title><?= esc($metaTitle ?? 'Yayasan Fajar') ?></title>
    <meta name="description" content="Website resmi Yayasan Fajar — jembatan kebaikan yang transparan dan berkelanjutan.">
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/site.min.css') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<?php helper(['admin', 'site']); ?>
<body class="yf-page text-slate-800 antialiased<?= is_admin() ? ' yf-admin-mode' : '' ?>">
    <?= $this->include('components/navbar') ?>
    <?php if (session('success') || session('error')): ?>
        <div class="pointer-events-none fixed inset-x-0 top-20 z-[70] flex justify-center px-4">
            <p class="pointer-events-auto max-w-lg rounded-xl px-4 py-3 text-sm font-semibold shadow-lg <?= session('error') ? 'bg-red-600 text-white' : 'bg-emerald-600 text-white' ?>">
                <?= esc(session('error') ?: session('success')) ?>
            </p>
        </div>
    <?php endif; ?>
    <main class="min-h-screen">
        <?= $this->renderSection('content') ?>
    </main>
    <?= $this->include('components/footer') ?>
    <?php if (is_admin()): ?>
        <?= $this->include('components/admin_inline_modal') ?>
        <script>
        window.YF_INLINE_EDIT = {
            loadUrl: <?= json_encode(site_url('admin/inline/load')) ?>,
            saveUrl: <?= json_encode(site_url('admin/inline/save')) ?>,
            deleteUrl: <?= json_encode(site_url('admin/inline/delete')) ?>,
            csrfToken: <?= json_encode(config('Security')->tokenName) ?>,
            csrfHash: <?= json_encode(csrf_hash()) ?>,
            csrfHeader: <?= json_encode(config('Security')->headerName) ?>
        };
        </script>
    <?php endif; ?>
    <script src="<?= base_url('assets/js/site.min.js') ?>" defer></script>
</body>
</html>

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($metaTitle ?? 'Admin') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900">
    <div class="flex min-h-screen">
        <?= $this->include('admin/components/sidebar') ?>
        <div class="flex-1">
            <?= $this->include('admin/components/header') ?>
            <main class="p-6">
                <?php if (session('success')): ?><div class="mb-4 rounded-lg bg-emerald-100 p-3 text-emerald-700"><?= esc(session('success')) ?></div><?php endif; ?>
                <?php if (session('error')): ?><div class="mb-4 rounded-lg bg-red-100 p-3 text-red-700"><?= esc(session('error')) ?></div><?php endif; ?>
                <?php if (session('errors')): ?>
                    <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-700">
                        <?php foreach ((array) session('errors') as $error): ?><p><?= esc($error) ?></p><?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>
</body>
</html>

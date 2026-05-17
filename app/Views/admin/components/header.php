<header class="border-b border-slate-200 bg-white px-6 py-4">
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-bold"><?= esc($metaTitle ?? 'Admin') ?></h1>
        <div class="flex items-center gap-4">
            <a href="<?= esc($backUrl ?? '/') ?>" class="text-sm font-semibold text-orange-600 hover:text-orange-700">← Kembali ke website</a>
            <span class="text-sm text-slate-600"><?= esc($adminName ?? 'Admin') ?></span>
            <form action="/admin/logout" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="rounded bg-slate-900 px-3 py-2 text-xs font-semibold text-white">Logout</button>
            </form>
        </div>
    </div>
</header>

<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<div class="rounded-2xl bg-white p-6 shadow-sm">
    <p class="text-sm text-slate-600">Pilih artikel yang ditampilkan sebagai featured di halaman artikel.</p>

    <form action="<?= site_url('admin/articles/featured') ?>" method="post" class="mt-6 space-y-3">
        <?= csrf_field() ?>
        <input type="hidden" name="back" value="<?= esc($backUrl ?? '/artikel') ?>">

        <?php if ($items === []): ?>
            <p class="text-sm text-slate-500">Belum ada artikel yang dipublish.</p>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 px-4 py-3 hover:border-orange-200">
                    <input
                        type="radio"
                        name="article_id"
                        value="<?= (int) $item['id'] ?>"
                        class="mt-1"
                        <?= (int) ($currentId ?? 0) === (int) $item['id'] ? 'checked' : '' ?>
                        required
                    >
                    <span>
                        <span class="block font-semibold text-slate-900"><?= esc($item['title'] ?? '') ?></span>
                        <span class="mt-0.5 block text-sm text-slate-500"><?= esc($item['category'] ?? 'Artikel') ?></span>
                    </span>
                </label>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="flex flex-wrap gap-3 pt-4">
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Simpan Featured</button>
            <a href="<?= esc($backUrl ?? '/artikel') ?>" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-4 flex justify-end">
    <a href="/admin/testimonials/new" class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white">Tambah Testimoni</a>
</div>
<div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr><th class="p-3">Nama</th><th class="p-3">Isi</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr class="border-t border-slate-100">
                    <td class="p-3"><?= esc($item['name']) ?></td>
                    <td class="p-3"><?= esc(character_limiter($item['content'], 60)) ?></td>
                    <td class="p-3"><?= $item['is_published'] ? 'Publish' : 'Draft' ?></td>
                    <td class="p-3">
                        <a href="/admin/testimonials/<?= esc((string) $item['id']) ?>/edit" class="text-blue-600">Edit</a>
                        <form action="/admin/testimonials/<?= esc((string) $item['id']) ?>/delete" method="post" class="inline">
                            <?= csrf_field() ?>
                            <button class="ml-3 text-red-600" onclick="return confirm('Hapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

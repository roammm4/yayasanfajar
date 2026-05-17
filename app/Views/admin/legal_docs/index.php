<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-4 flex justify-end">
    <a href="/admin/legal-docs/new" class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white">Tambah Dokumen</a>
</div>
<div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr><th class="p-3">Judul</th><th class="p-3">File</th><th class="p-3">Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr class="border-t border-slate-100">
                    <td class="p-3"><?= esc($item['title']) ?></td>
                    <td class="p-3"><a class="text-blue-600" href="<?= base_url($item['file_path']) ?>" target="_blank">Lihat File</a></td>
                    <td class="p-3">
                        <form action="/admin/legal-docs/<?= esc((string) $item['id']) ?>/delete" method="post" class="inline">
                            <?= csrf_field() ?>
                            <button class="text-red-600" onclick="return confirm('Hapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

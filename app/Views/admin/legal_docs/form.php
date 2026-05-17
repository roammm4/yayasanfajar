<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<form action="/admin/legal-docs" method="post" enctype="multipart/form-data" class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
    <?= csrf_field() ?>
    <input name="title" type="text" placeholder="Judul Dokumen" class="w-full rounded-lg border border-slate-300 px-4 py-2.5" value="<?= old('title') ?>">
    <input name="file" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Upload Dokumen</button>
</form>
<?= $this->endSection() ?>

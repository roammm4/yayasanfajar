<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<form action="<?= $item ? '/admin/programs/' . $item['id'] : '/admin/programs' ?>" method="post" enctype="multipart/form-data" class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
    <?= csrf_field() ?>
    <input name="title" type="text" placeholder="Judul Program" value="<?= old('title', $item['title'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <textarea name="summary" placeholder="Ringkasan" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('summary', $item['summary'] ?? '') ?></textarea>
    <input name="card_badge" type="text" placeholder="Badge kartu (mis. 320 siswa)" value="<?= old('card_badge', $item['card_badge'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <textarea name="description" rows="7" placeholder="Deskripsi lengkap" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('description', $item['description'] ?? '') ?></textarea>
    <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <select name="is_published" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        <option value="1" <?= old('is_published', $item['is_published'] ?? 1) == 1 ? 'selected' : '' ?>>Publish</option>
        <option value="0" <?= old('is_published', $item['is_published'] ?? 1) == 0 ? 'selected' : '' ?>>Draft</option>
    </select>
    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Simpan</button>
</form>
<?= $this->endSection() ?>

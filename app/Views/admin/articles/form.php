<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<form action="<?= $item ? '/admin/articles/' . $item['id'] : '/admin/articles' ?>" method="post" enctype="multipart/form-data" class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
    <?= csrf_field() ?>
    <input type="hidden" name="back" value="<?= esc($backUrl ?? '/artikel') ?>">
    <input name="title" type="text" placeholder="Judul Artikel" value="<?= old('title', $item['title'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <input name="category" type="text" placeholder="Kategori (mis. Pendidikan)" value="<?= old('category', $item['category'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <input name="author" type="text" placeholder="Penulis (mis. Tim Redaksi Fajar)" value="<?= old('author', $item['author'] ?? 'Tim Redaksi Fajar') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <textarea name="excerpt" placeholder="Ringkasan" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('excerpt', $item['excerpt'] ?? '') ?></textarea>
    <textarea name="content" rows="10" placeholder="Konten (rich text html sederhana)" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('content', $item['content'] ?? '') ?></textarea>
    <input name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input name="is_featured" type="checkbox" value="1" class="rounded border-slate-300" <?= old('is_featured', $item['is_featured'] ?? 0) ? 'checked' : '' ?>>
        Tampilkan sebagai artikel unggulan (featured)
    </label>
    <select name="is_published" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        <option value="1" <?= old('is_published', $item['is_published'] ?? 1) == 1 ? 'selected' : '' ?>>Publish</option>
        <option value="0" <?= old('is_published', $item['is_published'] ?? 1) == 0 ? 'selected' : '' ?>>Draft</option>
    </select>
    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Simpan</button>
        <a href="<?= esc($backUrl ?? '/artikel') ?>" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Batal</a>
    </div>
    <?php if ($item): ?>
        </form>
        <form action="/admin/articles/<?= (int) $item['id'] ?>/delete" method="post" class="mt-4 rounded-2xl border border-red-200 bg-red-50 p-4" onsubmit="return confirm('Hapus artikel ini?');">
            <?= csrf_field() ?>
            <input type="hidden" name="back" value="<?= esc($backUrl ?? '/artikel') ?>">
            <button type="submit" class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white">Hapus Artikel</button>
        </form>
    <?php else: ?>
        </form>
    <?php endif; ?>
<?= $this->endSection() ?>

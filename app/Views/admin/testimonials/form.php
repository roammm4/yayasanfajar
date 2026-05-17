<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<?php $i = $item ?? []; ?>
<form action="<?= $item ? '/admin/testimonials/' . $item['id'] : '/admin/testimonials' ?>" method="post" enctype="multipart/form-data" class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
    <?= csrf_field() ?>
    <input name="name" type="text" placeholder="Nama (mis. Ustaz Imran)" value="<?= old('name', $i['name'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <input name="role" type="text" placeholder="Peran (mis. Mitra masjid — Sumbawa)" value="<?= old('role', $i['role'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <textarea name="content" rows="5" placeholder="Kutipan testimoni" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('content', $i['content'] ?? '') ?></textarea>
    <input name="slide_image" type="text" placeholder="URL gambar carousel (kanan)" value="<?= old('slide_image', $i['slide_image'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <select name="avatar_color" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        <?php foreach (['emerald' => 'Hijau', 'red' => 'Merah', 'orange' => 'Oranye', 'amber' => 'Kuning'] as $val => $label): ?>
            <option value="<?= esc($val) ?>" <?= old('avatar_color', $i['avatar_color'] ?? 'emerald') === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach; ?>
    </select>
    <input name="sort_order" type="number" min="1" max="10" placeholder="Urutan slide (1–4)" value="<?= old('sort_order', $i['sort_order'] ?? 1) ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <input name="photo" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
    <select name="is_published" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        <option value="1" <?= old('is_published', $i['is_published'] ?? 1) == 1 ? 'selected' : '' ?>>Publish</option>
        <option value="0" <?= old('is_published', $i['is_published'] ?? 1) == 0 ? 'selected' : '' ?>>Draft</option>
    </select>
    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Simpan</button>
</form>
<?= $this->endSection() ?>

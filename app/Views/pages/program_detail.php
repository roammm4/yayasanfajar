<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<article class="yf-admin-section relative pt-28 pb-16">
    <?php if (isset($program['id'])): ?>
        <?= admin_field_edit([
            'target' => 'program',
            'entityId' => (int) $program['id'],
            'label' => 'Edit program',
            'class' => 'top-4 right-4',
        ]) ?>
    <?php endif; ?>
    <div class="mx-auto max-w-3xl px-4">
        <a href="<?= site_url('/program') ?>" class="text-sm text-red-500">← Kembali ke program</a>
        <h1 class="yf-section-gradient mt-3 text-3xl font-bold"><?= esc($program['title']) ?></h1>
        <p class="mt-3 text-slate-600"><?= esc($program['summary'] ?? '') ?></p>
        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
            <p class="whitespace-pre-line text-slate-700"><?= esc($program['description'] ?? '') ?></p>
        </div>
    </div>
</article>
<?= $this->endSection() ?>

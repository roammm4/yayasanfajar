<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <?php if (is_admin()): ?>
        <div class="yf-admin-toolbar">
            <div class="yf-admin-toolbar-inner">
                <p class="text-sm font-semibold text-slate-800">Mode edit artikel aktif</p>
                <div class="yf-admin-toolbar-actions">
                    <button type="button" class="yf-admin-btn yf-admin-btn-primary js-inline-edit-open" data-edit-target="article" data-entity-id="0">+ Tambah Artikel Baru</button>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?= $this->include('components/articles_hero', ['settings' => $settings ?? []]) ?>
    <?= $this->include('components/featured_article', ['featuredArticle' => $featuredArticle ?? null]) ?>
    <?= $this->include('components/articles_grid', [
        'articleItems' => $articleItems ?? [],
        'pager' => $pager ?? null,
        'activeCategory' => $activeCategory ?? '',
        'categoryFilters' => $categoryFilters ?? [],
    ]) ?>
<?= $this->endSection() ?>

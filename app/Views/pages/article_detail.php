<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <?= $this->include('components/article_detail_hero', ['article' => $article, 'settings' => $settings ?? []]) ?>
    <?= $this->include('components/article_detail_body', ['article' => $article]) ?>
    <?= $this->include('components/articles_related', [
        'relatedArticles' => $relatedArticles ?? [],
    ]) ?>
<?= $this->endSection() ?>

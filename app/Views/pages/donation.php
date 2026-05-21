<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <?= $this->include('components/donation_hero', ['settings' => $settings ?? []]) ?>
    <?= $this->include('components/donation_main', ['settings' => $settings ?? []]) ?>
<?= $this->endSection() ?>

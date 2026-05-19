<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <?= $this->include('components/hero') ?>
    <?= $this->include('components/about') ?>
    <?= $this->include('components/visi_misi') ?>
    <?= $this->include('components/program_landing_block') ?>
    <?= $this->include('components/testimonial') ?>
    <?= $this->include('components/cta_banner') ?>
<?= $this->endSection() ?>

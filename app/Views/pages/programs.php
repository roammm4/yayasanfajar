<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <?= $this->include('components/program_landing_block', ['isStandaloneProgramPage' => true]) ?>
    <?= $this->include('components/testimonial', ['withTopGap' => true]) ?>
    <?= $this->include('components/cta_banner') ?>
<?= $this->endSection() ?>

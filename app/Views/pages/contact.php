<?php
$s = $settings ?? [];

$kicker = trim((string) ($s['contact_kicker'] ?? '')) !== '' ? trim((string) $s['contact_kicker']) : 'HUBUNGI KAMI';
$headline = trim((string) ($s['contact_headline'] ?? '')) !== '' ? trim((string) $s['contact_headline']) : 'Mari berbincang & berbagi';
$highlight = trim((string) ($s['contact_highlight'] ?? '')) !== '' ? trim((string) $s['contact_highlight']) : 'kebaikan.';
$lead = trim((string) ($s['contact_lead'] ?? '')) !== '' ? trim((string) $s['contact_lead']) : 'Tim kami siap merespon pertanyaan, kerjasama, atau permohonan bantuan Anda.';
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section id="kontak" class="yf-contact-section scroll-mt-24 pt-28 pb-16 md:pb-20 lg:pb-24">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="yf-contact-intro yf-page-hero-intro mx-auto max-w-4xl text-center">
            <p class="text-xs font-bold uppercase tracking-[0.28em] text-red-500 md:text-sm"><?= esc($kicker) ?></p>
            <h1 class="yf-page-hero-title mt-4 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl md:text-4xl lg:text-[2.65rem]">
                <?= esc($headline) ?> <span class="text-orange-500"><?= esc($highlight) ?></span>
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-600 md:text-lg">
                <?= esc($lead) ?>
            </p>
        </div>

        <div class="mt-10 md:mt-12">
            <?= $this->include('components/contact_carousel', ['settings' => $s]) ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

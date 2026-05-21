<?php
$s = $settings ?? [];
helper('site');

$kicker = trim((string) ($s['donation_kicker'] ?? '')) !== '' ? trim((string) $s['donation_kicker']) : 'DONASI';
$headline = trim((string) ($s['donation_headline'] ?? '')) !== '' ? trim((string) $s['donation_headline']) : 'Titipkan kebaikan Anda di tangan yang amanah.';
$lead = trim((string) ($s['donation_lead'] ?? '')) !== '' ? trim((string) $s['donation_lead']) : 'Setiap donasi tercatat, terlacak, dan dilaporkan secara terbuka. Pilih program atau berikan donasi umum.';

$logoSrc = yf_logo_src();
?>
<section class="yf-donation-hero relative scroll-mt-24 overflow-hidden pt-28 pb-10 md:pb-14 lg:pb-16">
    <div class="yf-donation-hero-watermark pointer-events-none absolute inset-0 flex items-center justify-center" aria-hidden="true">
        <img
            src="<?= esc($logoSrc) ?>"
            alt=""
            class="h-[min(280px,55vw)] w-auto max-w-none object-contain opacity-[0.07] md:opacity-[0.09]"
            loading="eager"
        >
    </div>

    <div class="relative z-10 mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="yf-donation-intro yf-page-hero-intro mx-auto max-w-4xl text-center">
            <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3">
                <img src="<?= esc($logoSrc) ?>" alt="" class="h-9 w-9 shrink-0 object-contain sm:h-10 sm:w-10" width="40" height="40">
                <span class="yf-donation-hero-badge rounded-full px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] sm:px-5 sm:py-2 sm:text-xs"><?= esc($kicker) ?></span>
            </div>
            <h1 class="yf-page-hero-title mt-6 text-2xl font-extrabold leading-[1.15] tracking-tight text-slate-900 sm:text-3xl md:text-4xl lg:text-[3.15rem] lg:leading-[1.1]">
                <?= esc($headline) ?>
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-600 md:text-lg">
                <?= esc($lead) ?>
            </p>
        </div>
    </div>
</section>

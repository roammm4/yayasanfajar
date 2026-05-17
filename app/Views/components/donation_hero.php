<?php
$s = $settings ?? [];

$kicker = trim((string) ($s['donation_kicker'] ?? '')) !== '' ? trim((string) $s['donation_kicker']) : 'DONASI';
$headline = trim((string) ($s['donation_headline'] ?? '')) !== '' ? trim((string) $s['donation_headline']) : 'Titipkan kebaikan Anda di tangan yang amanah.';
$lead = trim((string) ($s['donation_lead'] ?? '')) !== '' ? trim((string) $s['donation_lead']) : 'Setiap donasi tercatat, terlacak, dan dilaporkan secara terbuka. Pilih program atau berikan donasi umum.';

$logoPng = FCPATH . 'assets/img/logo-yayasan-fajar.png';
$logoSrc = is_file($logoPng)
    ? base_url('assets/img/logo-yayasan-fajar.png')
    : base_url('assets/img/logo-yayasan-fajar.svg');
?>
<section class="yf-donation-hero relative scroll-mt-24 overflow-hidden pt-28 pb-10 md:pb-14 lg:pb-16">
    <div class="yf-donation-hero-watermark pointer-events-none absolute inset-y-0 right-0 w-[min(58vw,32rem)]" aria-hidden="true">
        <img
            src="<?= esc($logoSrc) ?>"
            alt=""
            class="absolute -right-6 top-1/2 h-[min(380px,88%)] w-auto max-w-none -translate-y-1/2 object-contain opacity-[0.12] md:opacity-[0.14]"
            loading="eager"
        >
    </div>

    <div class="relative z-10 mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2.5 sm:gap-3">
                <img src="<?= esc($logoSrc) ?>" alt="" class="h-9 w-9 shrink-0 object-contain sm:h-10 sm:w-10" width="40" height="40">
                <span class="yf-donation-hero-badge rounded-full px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] sm:px-5 sm:py-2 sm:text-xs"><?= esc($kicker) ?></span>
            </div>
            <h1 class="mt-6 text-3xl font-extrabold leading-[1.12] tracking-tight text-slate-900 sm:text-4xl md:text-5xl lg:text-[3.15rem] lg:leading-[1.08]">
                <?= esc($headline) ?>
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 md:text-lg">
                <?= esc($lead) ?>
            </p>
        </div>
    </div>
</section>

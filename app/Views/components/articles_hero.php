<?php
$s = $settings ?? [];

$kicker = trim((string) ($s['articles_kicker'] ?? '')) !== ''
    ? trim((string) $s['articles_kicker'])
    : 'BERITA & ARTIKEL';

$headline = trim((string) ($s['articles_headline'] ?? '')) !== ''
    ? trim((string) $s['articles_headline'])
    : 'Cerita yang menyalakan inspirasi.';

$logoPng = FCPATH . 'assets/img/logo-yayasan-fajar.png';
$logoSrc = is_file($logoPng)
    ? base_url('assets/img/logo-yayasan-fajar.png')
    : base_url('assets/img/logo-yayasan-fajar.svg');
?>
<section class="yf-articles-hero relative scroll-mt-24 overflow-hidden pt-28 pb-12 md:pb-16 lg:pb-20">
    <div class="yf-articles-hero-watermark pointer-events-none absolute inset-y-0 right-0 w-[min(58vw,32rem)]" aria-hidden="true">
        <img
            src="<?= esc($logoSrc) ?>"
            alt=""
            class="absolute -right-6 top-1/2 h-[min(380px,88%)] w-auto max-w-none -translate-y-1/2 object-contain opacity-[0.14] md:-right-4 md:opacity-[0.16] lg:h-[min(440px,90%)]"
            loading="eager"
        >
    </div>

    <div class="relative z-10 mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2.5 sm:gap-3">
                <img
                    src="<?= esc($logoSrc) ?>"
                    alt=""
                    class="h-9 w-9 shrink-0 object-contain sm:h-10 sm:w-10"
                    width="40"
                    height="40"
                    loading="eager"
                >
                <span class="yf-articles-hero-badge rounded-full px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] sm:px-5 sm:py-2 sm:text-xs">
                    <?= esc($kicker) ?>
                </span>
            </div>

            <h1 class="mt-6 text-3xl font-extrabold leading-[1.12] tracking-tight text-slate-900 sm:mt-7 sm:text-4xl md:text-5xl lg:text-[3.25rem] lg:leading-[1.08]">
                <?= esc($headline) ?>
            </h1>
        </div>
    </div>
</section>

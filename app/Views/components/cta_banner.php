<?php
$s = $settings ?? [];

$kicker = trim((string) ($s['cta_kicker'] ?? '')) !== '' ? trim((string) $s['cta_kicker']) : 'BERSAMA LEBIH BERMAKNA';
$titleLine = trim((string) ($s['cta_title'] ?? '')) !== '' ? trim((string) $s['cta_title']) : 'Setiap donasi Anda adalah';
$titleHighlight = trim((string) ($s['cta_highlight'] ?? '')) !== '' ? trim((string) $s['cta_highlight']) : 'harapan baru.';
$body = trim((string) ($s['cta_description'] ?? '')) !== '' ? trim((string) $s['cta_description']) : 'Setiap rupiah yang Anda titipkan tercatat, terlacak, dan dipertanggungjawabkan secara terbuka.';

$bgRaw = trim((string) ($s['cta_bg_image_url'] ?? ''));
$bgImage = $bgRaw !== '' ? $bgRaw : 'https://images.unsplash.com/photo-1416879595882-3373a0480b28?auto=format&fit=crop&w=1600&q=85';

$waDigits = preg_replace('/\D/', '', (string) ($s['contact_wa'] ?? '6281234567890'));
$waLink = $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Halo, saya ingin bergabung sebagai relawan Yayasan Fajar.') : site_url('/#kontak');

$logoPng = FCPATH . 'assets/img/logo-yayasan-fajar.png';
$logoSrc = is_file($logoPng)
    ? base_url('assets/img/logo-yayasan-fajar.png')
    : base_url('assets/img/logo-yayasan-fajar.svg');
?>
<section id="cta-donasi" class="scroll-mt-24 pb-16 md:pb-20 lg:pb-24">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="yf-cta-banner relative min-h-[380px] overflow-hidden rounded-[2rem] md:min-h-[420px] md:rounded-[2.5rem] lg:min-h-[460px] lg:rounded-[2.75rem]">
            <div class="yf-admin-media-wrap absolute inset-0">
            <img
                src="<?= esc($bgImage) ?>"
                alt=""
                class="h-full w-full object-cover"
                loading="lazy"
                width="1600"
                height="900"
            >
            <?= admin_field_edit(['target' => 'cta', 'label' => 'Edit gambar CTA']) ?>
            </div>
            <div class="yf-cta-overlay absolute inset-0" aria-hidden="true"></div>

            <div class="relative z-[2] flex h-full min-h-[380px] flex-col justify-center px-6 py-10 md:min-h-[420px] md:px-12 md:py-14 lg:min-h-[460px] lg:px-16 lg:py-16">
                <div class="relative max-w-2xl">
                    <img src="<?= esc($logoSrc) ?>" alt="" class="h-12 w-12 object-contain md:h-14 md:w-14" width="56" height="56" loading="lazy">

                    <p class="mt-5 text-xs font-bold uppercase tracking-[0.28em] text-[#ffb800] md:text-sm"><?= esc($kicker) ?></p>

                    <h2 class="mt-4 text-3xl font-extrabold leading-[1.12] tracking-tight text-white md:text-4xl lg:text-[2.75rem] lg:leading-[1.1]">
                        <?= esc($titleLine) ?>
                        <span class="text-[#ffb800]"><?= esc($titleHighlight) ?></span>
                    </h2>

                    <p class="mt-5 max-w-lg text-base leading-relaxed text-white/90 md:text-lg">
                        <?= esc($body) ?>
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="<?= site_url('/donasi') ?>" class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-slate-900 shadow-lg transition hover:bg-slate-50 md:px-7 md:py-4 md:text-base">
                            <svg class="h-5 w-5 text-slate-900" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            Donasi Sekarang
                        </a>
                        <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border-2 border-white/90 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/20 md:px-7 md:py-4 md:text-base">
                            Gabung Relawan
                        </a>
                    </div>
                </div>

                <img
                    src="<?= esc($logoSrc) ?>"
                    alt=""
                    class="pointer-events-none absolute bottom-4 right-4 h-28 w-28 object-contain opacity-[0.22] md:bottom-6 md:right-8 md:h-36 md:w-36 lg:h-44 lg:w-44"
                    width="176"
                    height="176"
                    loading="lazy"
                    aria-hidden="true"
                >
            </div>
        </div>
    </div>
</section>

<?php
$s = $settings ?? [];
$stats = $stats ?? [];

$defaultAboutBody = 'Yayasan Fajar lahir dari keyakinan bahwa setiap orang berhak atas kesempatan yang setara — pendidikan yang layak, kehidupan yang bermartabat, dan kepedulian yang tulus. Kami menjembatani niat baik menjadi aksi nyata yang terukur.';

$kicker = $s['about_kicker'] ?? 'TENTANG KAMI';
$headlineRaw = $s['about_headline'] ?? 'Sebuah ikhtiar kolektif untuk Indonesia yang lebih bercahaya.';
$highlight = $s['about_highlight'] ?? 'bercahaya.';
$aboutImg = $s['about_image_url'] ?? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85';
$volunteers = $s['about_volunteers'] ?? '200+';
$year = $s['about_year'] ?? '2014';
$yearCaption = $s['about_year_caption'] ?? 'Berdiri & terdaftar resmi di Kemenkumham RI';
$f1 = $s['about_feature_1'] ?? 'Amanah';
$f2 = $s['about_feature_2'] ?? 'Empati';
$f3 = $s['about_feature_3'] ?? 'Berdampak';

$aboutBody = trim((string) ($s['about_content'] ?? ''));
if ($aboutBody === '') {
    $aboutBody = $defaultAboutBody;
}

$safeHeadline = esc($headlineRaw);
$headlineHtml = $safeHeadline;
if ($highlight !== '' && preg_match('/' . preg_quote($highlight, '/') . '/u', $headlineRaw)) {
    $headlineHtml = preg_replace(
        '/' . preg_quote($highlight, '/') . '/u',
        '<span class="yf-about-highlight">' . esc($highlight) . '</span>',
        $safeHeadline,
        1
    );
}

$statDonatur = trim((string) ($s['stat_donatur'] ?? '')) !== '' ? trim((string) $s['stat_donatur']) : '12.480+';
$statPenerima = trim((string) ($s['stat_penerima'] ?? '')) !== '' ? trim((string) $s['stat_penerima']) : '37.520';
$statProgram = trim((string) ($s['stat_program'] ?? ''));
$statProgram = $statProgram !== '' ? $statProgram : '84';
$statTahun = trim((string) ($s['stat_tahun'] ?? '')) !== '' ? trim((string) $s['stat_tahun']) : '12';
?>
<section id="tentang" class="yf-about-section scroll-mt-24 py-16 md:py-20 lg:py-28">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="grid items-start gap-12 lg:grid-cols-2 lg:gap-16 xl:gap-24">
            <div class="yf-reveal relative order-2 min-w-0 lg:order-1">
                <div class="relative mx-auto max-w-xl lg:max-w-none">
                    <div class="yf-admin-media-wrap">
                    <img
                        src="<?= esc($aboutImg) ?>"
                        alt="Tim dan relawan Yayasan Fajar"
                        class="aspect-[4/5] w-full max-h-[560px] rounded-[1.75rem] object-cover shadow-[0_24px_60px_-12px_rgba(251,146,60,0.25)] ring-1 ring-black/5 md:rounded-[2rem] lg:max-h-[640px] lg:rounded-[2.25rem]"
                        loading="lazy"
                        width="640"
                        height="800"
                    >
                    <?= admin_field_edit(['target' => 'about', 'label' => 'Edit gambar tentang']) ?>
                    </div>
                    <div class="absolute left-4 top-4 z-10 max-w-[230px] rounded-2xl border border-white/90 bg-white p-3.5 shadow-[0_12px_40px_-8px_rgba(15,23,42,0.12)] md:left-6 md:top-6 md:p-4">
                        <div class="flex items-center gap-2.5">
                            <div class="flex -space-x-2">
                                <span class="inline-flex h-9 w-9 rounded-full border-2 border-white bg-red-500 shadow-sm"></span>
                                <span class="inline-flex h-9 w-9 rounded-full border-2 border-white bg-orange-500 shadow-sm"></span>
                                <span class="inline-flex h-9 w-9 rounded-full border-2 border-white bg-emerald-500 shadow-sm"></span>
                            </div>
                            <p class="text-[13px] font-bold leading-snug text-[#1a1a1a] md:text-sm"><?= esc($volunteers) ?> Relawan aktif</p>
                        </div>
                    </div>
                    <div class="absolute bottom-4 right-4 z-10 w-[min(100%,260px)] rounded-2xl border border-orange-100/90 bg-white p-4 shadow-[0_16px_48px_-12px_rgba(15,23,42,0.14)] md:bottom-6 md:right-6 md:p-5">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#888888]">SEJAK</p>
                        <p class="yf-about-year-gradient mt-1.5 text-3xl font-extrabold leading-none tracking-tight md:text-[2.5rem]"><?= esc($year) ?></p>
                        <p class="mt-2 text-[13px] leading-snug text-[#4a4a4a]"><?= esc($yearCaption) ?></p>
                    </div>
                </div>
            </div>

            <div class="yf-reveal yf-reveal-delay-2 order-1 flex min-w-0 w-full flex-col lg:order-2">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-orange-600 md:text-sm"><?= esc($kicker) ?></p>
                <h2 class="mt-4 max-w-xl text-3xl font-extrabold leading-[1.12] tracking-tight text-[#1a1a1a] md:text-4xl lg:text-[2.65rem] lg:leading-[1.1]">
                    <?= $headlineHtml ?>
                </h2>
                <p class="mt-6 max-w-xl text-base leading-[1.75] text-[#4a4a4a] md:text-lg md:leading-[1.7]">
                    <?= esc($aboutBody) ?>
                </p>

                <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-5">
                    <div class="flex flex-col items-center rounded-2xl border border-black/[0.06] bg-white px-5 py-6 text-center shadow-[0_8px_30px_-8px_rgba(15,23,42,0.08)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-[#ff6b00] to-[#ffb800] text-white shadow-md">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                        <span class="mt-4 text-sm font-bold text-[#1a1a1a]"><?= esc($f1) ?></span>
                    </div>
                    <div class="flex flex-col items-center rounded-2xl border border-black/[0.06] bg-white px-5 py-6 text-center shadow-[0_8px_30px_-8px_rgba(15,23,42,0.08)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-[#ff6b00] to-[#ffb800] text-white shadow-md">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </span>
                        <span class="mt-4 text-sm font-bold text-[#1a1a1a]"><?= esc($f2) ?></span>
                    </div>
                    <div class="flex flex-col items-center rounded-2xl border border-black/[0.06] bg-white px-5 py-6 text-center shadow-[0_8px_30px_-8px_rgba(15,23,42,0.08)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-[#ff6b00] to-[#ffb800] text-white shadow-md">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.4 7.2h7.6l-6 4.8 2.3 7L12 16.8 5.7 21l2.3-7-6-4.8h7.6L12 2z"/></svg>
                        </span>
                        <span class="mt-4 text-sm font-bold text-[#1a1a1a]"><?= esc($f3) ?></span>
                    </div>
                </div>

                <div class="mt-12 w-full min-w-0 border-t border-[#e5e5e5] pt-10">
                    <div class="yf-about-stats-row">
                        <div class="yf-about-stat-cell flex flex-col items-center text-center">
                            <p class="yf-about-stat-nums font-extrabold"><?= esc($statDonatur) ?></p>
                            <p class="mt-2 max-w-[9rem] text-[10px] font-bold uppercase leading-tight tracking-[0.12em] text-[#888888] sm:text-[11px] sm:tracking-[0.14em] md:text-xs">Donatur</p>
                        </div>
                        <div class="yf-about-stat-cell flex flex-col items-center text-center">
                            <p class="yf-about-stat-nums font-extrabold"><?= esc($statPenerima) ?></p>
                            <p class="mt-2 max-w-[9rem] text-[10px] font-bold uppercase leading-tight tracking-[0.12em] text-[#888888] sm:text-[11px] sm:tracking-[0.14em] md:text-xs">Penerima</p>
                        </div>
                        <div class="yf-about-stat-cell flex flex-col items-center text-center">
                            <p class="yf-about-stat-nums font-extrabold"><?= esc($statProgram) ?></p>
                            <p class="mt-2 max-w-[9rem] text-[10px] font-bold uppercase leading-tight tracking-[0.12em] text-[#888888] sm:text-[11px] sm:tracking-[0.14em] md:text-xs">Program</p>
                        </div>
                        <div class="yf-about-stat-cell flex flex-col items-center text-center">
                            <p class="yf-about-stat-nums font-extrabold"><?= esc($statTahun) ?></p>
                            <p class="mt-2 max-w-[9rem] text-[10px] font-bold uppercase leading-tight tracking-[0.12em] text-[#888888] sm:text-[11px] sm:tracking-[0.14em] md:text-xs">Tahun</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

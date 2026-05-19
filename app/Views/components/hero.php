<?php
$s = $settings ?? [];
$badge = $s['hero_badge'] ?? 'LEMBAGA RESMI & TERVERIFIKASI';
$desc = $s['hero_description'] ?? 'Yayasan Fajar hadir sebagai jembatan kebaikan — menyatukan donatur, relawan, dan penerima manfaat dalam gerakan sosial yang transparan, terukur, dan berkelanjutan.';
$titleRaw = $s['hero_title'] ?? 'Menyalakan Harapan, Membangun Masa Depan.';
$waDigits = preg_replace('/\D/', '', (string) ($s['contact_wa'] ?? '6281234567890'));
$waLink = $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Halo, saya ingin informasi menjadi relawan Yayasan Fajar.') : site_url('/#kontak');

helper('site');
$logoSrc = yf_logo_src();

// Sorot kata "Harapan" seperti desain (fallback parsing)
$highlight = 'Harapan';
$safeTitle = esc($titleRaw);
$highlightSpan = '<span class="yf-text-gradient">' . esc($highlight) . '</span>';
if (preg_match('/' . preg_quote($highlight, '/') . '/u', $titleRaw)) {
    $titleHtml = preg_replace(
        '/' . preg_quote($highlight, '/') . '/u',
        $highlightSpan,
        $safeTitle,
        1
    );
} else {
    $titleHtml = $safeTitle;
}

$heroImgRaw = trim((string) ($s['hero_image_url'] ?? ''));
$heroImg = $heroImgRaw !== '' ? $heroImgRaw : 'https://images.unsplash.com/photo-1509099836639-18ba1795216d?auto=format&fit=crop&w=1400&q=85';
?>
<section id="hero" class="yf-hero-bg yf-hero-section relative scroll-mt-24 overflow-hidden pt-24 pb-16 md:pt-28 md:pb-24 lg:pt-32 lg:pb-28 xl:pt-36 xl:pb-32">
    <div class="yf-hero-orb yf-hero-orb-a" aria-hidden="true"></div>
    <div class="yf-hero-orb yf-hero-orb-b" aria-hidden="true"></div>
    <div class="mx-auto grid w-full max-w-[90rem] gap-12 px-5 sm:px-8 md:grid-cols-[minmax(0,1.08fr)_minmax(0,0.92fr)] md:items-center md:gap-14 lg:gap-16 xl:gap-20 lg:px-10 xl:px-14">
        <div class="yf-reveal order-2 md:order-1">
            <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50/95 px-3 py-1.5 shadow-sm">
                <svg class="h-4 w-4 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                <span class="yf-badge-text text-[11px] font-bold uppercase tracking-wide md:text-xs"><?= esc($badge) ?></span>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <img src="<?= esc($logoSrc) ?>" alt="" class="h-16 w-16 object-contain md:h-[4.5rem] md:w-[4.5rem] lg:h-20 lg:w-20" width="80" height="80" loading="eager">
                <span class="leading-tight">
                    <span class="block text-xl font-extrabold tracking-tight text-slate-900 md:text-2xl lg:text-3xl">Yayasan <span class="yf-brand-gradient">Fajar</span></span>
                    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500 md:text-[11px]">FAJAR FOUNDATION</span>
                </span>
            </div>

            <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl xl:text-7xl">
                <?= $titleHtml ?>
            </h1>

            <p class="mt-6 max-w-2xl text-base leading-relaxed text-stone-700 md:text-lg lg:text-xl">
                <?= esc($desc) ?>
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="<?= site_url('/donasi') ?>" class="yf-btn-donate-gradient yf-btn-shine inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-sm font-bold transition md:px-8 md:py-4 md:text-base">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    Donasi Sekarang
                </a>
                <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border-2 border-slate-200 bg-white px-7 py-3.5 text-sm font-bold text-slate-800 shadow-sm transition hover:border-orange-200 hover:bg-orange-50/50">
                    <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Gabung Relawan
                </a>
            </div>

            <div class="mt-8 flex items-center gap-3">
                <div class="flex -space-x-2">
                    <span class="relative z-[4] inline-flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-red-500 text-xs font-bold text-white shadow-sm">A</span>
                    <span class="relative z-[3] inline-flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-orange-500 text-xs font-bold text-white shadow-sm">B</span>
                    <span class="relative z-[2] inline-flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-amber-400 text-xs font-bold text-white shadow-sm">C</span>
                    <span class="relative z-[1] inline-flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-emerald-500 text-xs font-bold text-white shadow-sm">+</span>
                </div>
                <p class="text-sm font-semibold text-slate-700 md:text-base"><span class="yf-text-gradient font-extrabold">12.480+</span> donatur sudah bergabung</p>
            </div>
        </div>

        <div class="yf-reveal yf-reveal-delay-2 relative order-1 md:order-2">
            <div class="relative mx-auto w-full max-w-lg md:max-w-none">
                <div class="yf-admin-media-wrap">
                    <img
                        src="<?= esc($heroImg) ?>"
                        alt="Kegiatan Yayasan Fajar bersama anak-anak dan relawan"
                        class="yf-hero-float aspect-[4/5] min-h-[280px] w-full rounded-[2.5rem] object-cover shadow-2xl shadow-orange-200/40 ring-1 ring-white/60 sm:min-h-[360px] md:aspect-[3/4] md:min-h-[420px] md:rounded-[3rem] lg:min-h-[520px] xl:min-h-[580px]"
                        loading="lazy"
                        decoding="async"
                        width="720"
                        height="900"
                    >
                    <?= admin_field_edit(['target' => 'hero', 'label' => 'Edit gambar hero']) ?>
                </div>
                <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener noreferrer" class="absolute bottom-[5.5rem] right-3 z-20 flex h-12 w-12 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg shadow-slate-900/20 ring-4 ring-white/90 transition hover:scale-105 hover:brightness-110 md:bottom-[6.5rem] md:right-5 md:h-14 md:w-14 lg:bottom-[7rem]" aria-label="Chat WhatsApp Yayasan Fajar">
                    <svg class="h-6 w-6 md:h-7 md:w-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.881 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </a>
                <div class="absolute -bottom-2 left-1/2 z-10 w-[calc(100%-1.5rem)] max-w-[420px] -translate-x-1/2 rounded-2xl border border-orange-100/80 bg-white p-4 shadow-xl shadow-slate-200/80 md:left-8 md:w-full md:max-w-[92%] md:translate-x-0">
                    <div class="flex items-start gap-3">
                        <span class="yf-btn-donate-gradient flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-white shadow-md">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.4 7.2h7.6l-6 4.8 2.3 7L12 16.8 5.7 21l2.3-7-6-4.8h7.6L12 2z"/></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-slate-500">Program berjalan</p>
                            <p class="mt-0.5 text-sm font-extrabold leading-snug text-slate-900 md:text-base">Beasiswa Fajar 2026 · 320 siswa</p>
                        </div>
                        <a href="<?= site_url('/donasi') ?>" class="shrink-0 self-center text-sm font-bold text-red-600 hover:text-red-700">
                            Bantu <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

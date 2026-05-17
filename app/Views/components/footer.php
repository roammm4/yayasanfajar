<?php
$s = $settings ?? [];

$logoPng = FCPATH . 'assets/img/logo-yayasan-fajar.png';
$logoSrc = is_file($logoPng)
    ? base_url('assets/img/logo-yayasan-fajar.png')
    : base_url('assets/img/logo-yayasan-fajar.svg');

$footerDesc = trim((string) ($s['footer_description'] ?? '')) !== ''
    ? trim((string) $s['footer_description'])
    : 'Yayasan Fajar adalah lembaga sosial yang berkomitmen menyalakan harapan melalui pendidikan, kepedulian sosial, dan keumatan.';

$address = trim((string) ($s['contact_address'] ?? '')) !== ''
    ? trim((string) $s['contact_address'])
    : 'Jl. Harapan No. 17, Jakarta Selatan, Indonesia';

$email = trim((string) ($s['contact_email'] ?? '')) !== ''
    ? trim((string) $s['contact_email'])
    : 'halo@yayasanfajar.org';

$waRaw = trim((string) ($s['contact_wa'] ?? '6281234567890'));
$waDigits = preg_replace('/\D/', '', $waRaw);
$waDisplay = $waDigits;
if (strlen($waDigits) >= 10 && str_starts_with($waDigits, '62')) {
    $waDisplay = '+62 ' . substr($waDigits, 2, 3) . '-' . substr($waDigits, 5, 4) . '-' . substr($waDigits, 9);
} elseif ($waDigits !== '') {
    $waDisplay = '+' . $waDigits;
}
$waLink = $waDigits !== '' ? 'https://wa.me/' . $waDigits : site_url('/kontak');
$waVolunteerLink = $waDigits !== ''
    ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Halo, saya ingin bergabung sebagai relawan Yayasan Fajar.')
    : site_url('/kontak');

$legalNote = trim((string) ($s['footer_legal_note'] ?? '')) !== ''
    ? trim((string) $s['footer_legal_note'])
    : 'Terdaftar resmi • SK Kemenkumham • NPWP aktif';

$year = (int) date('Y');

$socialInstagram = trim((string) ($s['social_instagram_url'] ?? ''));
$socialFacebook = trim((string) ($s['social_facebook_url'] ?? ''));
$socialYoutube = trim((string) ($s['social_youtube_url'] ?? ''));

$exploreLinks = [
    ['Tentang', site_url('/#tentang')],
    ['Visi & Misi', site_url('/#visi-misi')],
    ['Program', site_url('/program')],
    ['Berita', site_url('/artikel')],
    ['Galeri', site_url('/#program')],
];

$actionLinks = [
    ['Donasi', site_url('/donasi')],
    ['Gabung Relawan', $waVolunteerLink, true],
    ['Legalitas', site_url('/kontak') . '#yf-footer-legal'],
    ['Testimoni', site_url('/#testimoni')],
    ['Kontak', site_url('/kontak')],
];
?>
<footer class="yf-site-footer relative overflow-hidden text-slate-300">
    <div class="yf-footer-watermark pointer-events-none absolute inset-y-0 right-0 w-[min(52vw,28rem)]" aria-hidden="true">
        <img src="<?= esc($logoSrc) ?>" alt="" class="absolute -right-8 top-1/2 h-[min(420px,85%)] w-auto max-w-none -translate-y-1/2 object-contain opacity-[0.07]">
    </div>

    <div class="relative z-10 mx-auto w-full max-w-[90rem] px-5 py-14 sm:px-8 lg:px-10 xl:px-14">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8 xl:gap-10">
            <div class="sm:col-span-2 lg:col-span-5">
                <a href="<?= site_url('/#hero') ?>" class="inline-flex items-center gap-3">
                    <img src="<?= esc($logoSrc) ?>" alt="Logo Yayasan Fajar" class="h-11 w-11 object-contain" width="44" height="44" loading="lazy">
                    <span class="leading-tight">
                        <span class="block text-lg font-extrabold text-white">Yayasan <span class="text-emerald-400">Fajar</span></span>
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">FAJAR FOUNDATION</span>
                    </span>
                </a>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-slate-400"><?= esc($footerDesc) ?></p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <?php if ($socialInstagram !== ''): ?>
                        <a href="<?= esc($socialInstagram) ?>" target="_blank" rel="noopener noreferrer" class="yf-footer-social" aria-label="Instagram">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ($socialFacebook !== ''): ?>
                        <a href="<?= esc($socialFacebook) ?>" target="_blank" rel="noopener noreferrer" class="yf-footer-social" aria-label="Facebook">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ($socialYoutube !== ''): ?>
                        <a href="<?= esc($socialYoutube) ?>" target="_blank" rel="noopener noreferrer" class="yf-footer-social" aria-label="YouTube">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if ($socialInstagram === '' && $socialFacebook === '' && $socialYoutube === ''): ?>
                        <a href="https://instagram.com/" target="_blank" rel="noopener noreferrer" class="yf-footer-social" aria-label="Instagram">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        <a href="https://facebook.com/" target="_blank" rel="noopener noreferrer" class="yf-footer-social" aria-label="Facebook">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="https://youtube.com/" target="_blank" rel="noopener noreferrer" class="yf-footer-social" aria-label="YouTube">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-2">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-white">Jelajahi</p>
                <ul class="mt-4 space-y-2.5">
                    <?php foreach ($exploreLinks as [$label, $url]): ?>
                        <li>
                            <a href="<?= esc($url) ?>" class="yf-footer-link text-sm"><?= esc($label) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-white">Aksi</p>
                <ul class="mt-4 space-y-2.5">
                    <?php foreach ($actionLinks as $item):
                        $label = $item[0];
                        $url = $item[1];
                        $external = $item[2] ?? false;
                    ?>
                        <li>
                            <a href="<?= esc($url) ?>" class="yf-footer-link text-sm"<?= $external ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= esc($label) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-white">Kontak</p>
                <ul class="mt-4 space-y-4">
                    <li class="flex gap-3">
                        <span class="yf-footer-icon mt-0.5 shrink-0" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <span class="text-sm leading-relaxed text-slate-400"><?= esc($address) ?></span>
                    </li>
                    <li class="flex gap-3">
                        <span class="yf-footer-icon mt-0.5 shrink-0" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener noreferrer" class="yf-footer-link text-sm"><?= esc($waDisplay) ?></a>
                    </li>
                    <li class="flex gap-3">
                        <span class="yf-footer-icon mt-0.5 shrink-0" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <a href="mailto:<?= esc($email) ?>" class="yf-footer-link text-sm"><?= esc($email) ?></a>
                    </li>
                </ul>
            </div>
        </div>

        <div id="yf-footer-legal" class="yf-footer-bar mt-12 flex flex-col gap-3 border-t border-white/10 pt-8 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:text-sm">
            <p>&copy; <?= esc((string) $year) ?> Yayasan Fajar. Semua hak dilindungi.</p>
            <p class="text-slate-500"><?= esc($legalNote) ?></p>
        </div>
    </div>
</footer>

<a
    href="<?= esc($waLink) ?>"
    target="_blank"
    rel="noopener noreferrer"
    class="yf-wa-fab fixed bottom-6 right-6 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg shadow-emerald-900/30 transition hover:scale-105 hover:bg-[#20bd5a] focus:outline-none focus:ring-4 focus:ring-[#25D366]/40"
    aria-label="Hubungi kami via WhatsApp"
>
    <svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>

<?php
helper(['admin', 'site']);
$logoSrc = yf_logo_src();

$links = [
    ['Beranda', site_url('/#hero')],
    ['Tentang', site_url('/#tentang')],
    ['Visi & Misi', site_url('/#visi-misi')],
    ['Program', site_url('/program')],
    ['Kontak', site_url('/kontak')],
    ['Artikel', site_url('/artikel')],
];
?>
<header class="yf-nav" id="yf-site-nav">
    <div class="yf-nav-bar mx-auto flex w-full max-w-[90rem] items-center justify-between gap-3 px-5 py-3 sm:px-8 lg:px-10 xl:px-14">
        <a href="<?= site_url('/#hero') ?>" class="flex min-w-0 shrink items-center gap-2.5 sm:gap-3">
            <img src="<?= esc($logoSrc) ?>" alt="Logo Yayasan Fajar" class="h-11 w-11 shrink-0 object-contain sm:h-12 sm:w-12 lg:h-14 lg:w-14" width="56" height="56">
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-base font-extrabold tracking-tight sm:text-lg lg:text-xl"><span class="text-slate-900">Yayasan </span><span class="yf-brand-gradient">Fajar</span></span>
                <span class="block truncate text-[9px] font-semibold uppercase tracking-[0.18em] text-slate-500 sm:text-[10px] lg:text-[11px]">FAJAR FOUNDATION</span>
            </span>
        </a>

        <button
            type="button"
            class="yf-nav-toggle nav-toggle"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="yf-nav-panel"
        >
            <span class="yf-nav-toggle-bar" aria-hidden="true"></span>
            <span class="yf-nav-toggle-bar" aria-hidden="true"></span>
            <span class="yf-nav-toggle-bar" aria-hidden="true"></span>
        </button>

        <button type="button" class="yf-nav-backdrop nav-backdrop" tabindex="-1" aria-label="Tutup menu"></button>

        <nav id="yf-nav-panel" class="yf-nav-panel nav-menu" aria-label="Navigasi utama">
            <ul class="yf-nav-list">
                <?php foreach ($links as [$label, $url]): ?>
                    <li>
                        <a href="<?= esc($url) ?>" class="yf-nav-link"><?= esc($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if (is_admin()): ?>
                <div class="yf-nav-admin">
                    <a href="<?= site_url('admin') ?>" class="yf-nav-admin-link">Analytics</a>
                    <form action="<?= site_url('admin/logout') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="yf-nav-logout">Logout</button>
                    </form>
                </div>
            <?php endif; ?>

            <div class="yf-nav-donate-wrap">
                <a href="<?= site_url('/donasi') ?>" class="yf-btn-donate-gradient yf-nav-donate">
                    <svg class="h-4 w-4 shrink-0 lg:h-5 lg:w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    Donasi
                </a>
            </div>
        </nav>
    </div>
</header>

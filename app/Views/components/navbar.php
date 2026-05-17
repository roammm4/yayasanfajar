<?php
helper('admin');
$s = $settings ?? [];
$logoPng = FCPATH . 'assets/img/logo-yayasan-fajar.png';
$logoSrc = is_file($logoPng)
    ? base_url('assets/img/logo-yayasan-fajar.png')
    : base_url('assets/img/logo-yayasan-fajar.svg');
?>
<header class="yf-nav fixed inset-x-0 top-0 z-50 border-b border-orange-100/60 bg-white/80 backdrop-blur-md">
    <div class="mx-auto flex w-full max-w-[90rem] items-center justify-between gap-4 px-5 py-3 sm:px-8 lg:px-10 xl:px-14">
        <a href="<?= site_url('/#hero') ?>" class="flex items-center gap-3 shrink-0">
            <img src="<?= esc($logoSrc) ?>" alt="Logo Yayasan Fajar" class="h-12 w-12 object-contain md:h-14 md:w-14 lg:h-16 lg:w-16" width="64" height="64">
            <span class="leading-tight">
                <span class="block text-lg font-extrabold tracking-tight md:text-xl lg:text-2xl"><span class="text-slate-900">Yayasan </span><span class="yf-brand-gradient">Fajar</span></span>
                <span class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500 md:text-[11px]">FAJAR FOUNDATION</span>
            </span>
        </a>

        <button type="button" class="nav-toggle inline-flex flex-col justify-center gap-1 rounded-xl border border-slate-200 bg-white p-2.5 md:hidden" aria-label="Buka menu">
            <span class="h-0.5 w-5 rounded-full bg-slate-700"></span>
            <span class="h-0.5 w-5 rounded-full bg-slate-700"></span>
            <span class="h-0.5 w-5 rounded-full bg-slate-700"></span>
        </button>

        <nav class="nav-menu absolute left-0 top-full z-40 hidden w-full flex-col gap-1 border-b border-orange-100/80 bg-white/95 px-4 py-4 shadow-sm md:static md:flex md:w-auto md:flex-row md:items-center md:gap-1 md:border-0 md:bg-transparent md:p-0 md:shadow-none">
            <ul class="flex flex-col gap-0.5 md:flex-row md:items-center md:gap-0">
                <?php
                $links = [
                    ['Beranda', site_url('/#hero')],
                    ['Tentang', site_url('/#tentang')],
                    ['Visi & Misi', site_url('/#visi-misi')],
                    ['Program', site_url('/program')],
                    ['Kontak', site_url('/kontak')],
                    ['Artikel', site_url('/artikel')],
                ];
                foreach ($links as [$label, $url]):
                ?>
                    <li>
                        <a href="<?= esc($url) ?>" class="yf-nav-link block rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-orange-50 hover:text-[#FF8C00] md:inline-block md:px-3.5 md:text-base"><?= esc($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if (is_admin()): ?>
                <div class="mt-3 flex flex-col gap-2 border-t border-orange-100/80 pt-3 md:mt-0 md:ml-3 md:flex-row md:items-center md:border-t-0 md:pt-0">
                    <a href="<?= site_url('admin') ?>" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:border-orange-200">Analytics</a>
                    <form action="<?= site_url('admin/logout') ?>" method="post" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white md:w-auto">Logout</button>
                    </form>
                </div>
            <?php endif; ?>
            <div class="mt-3 md:mt-0 md:ml-2">
                <a href="<?= site_url('/donasi') ?>" class="yf-btn-donate-gradient inline-flex w-full items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition md:w-auto md:px-6 md:py-3 md:text-base">
                    <svg class="h-4 w-4 md:h-5 md:w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    Donasi
                </a>
            </div>
        </nav>
    </div>
</header>

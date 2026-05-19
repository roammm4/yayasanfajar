<?php
$s = $settings ?? [];
$stats = $stats ?? [];
$testimonials = $testimonials ?? [];
$withTopGap = (bool) ($withTopGap ?? false);

$statDonatur = trim((string) ($s['stat_donatur'] ?? '')) !== '' ? trim((string) $s['stat_donatur']) : '12.480+';
$statPenerima = trim((string) ($s['stat_penerima'] ?? '')) !== '' ? trim((string) $s['stat_penerima']) : '37.520';
$statProgram = trim((string) ($s['stat_program'] ?? ''));
$statProgram = $statProgram !== '' ? $statProgram : (string) ($stats['program_count'] ?? 84);
$statTahun = trim((string) ($s['stat_tahun'] ?? '')) !== '' ? trim((string) $s['stat_tahun']) : '12';

$avatarMap = [
    'emerald' => 'bg-emerald-500',
    'red' => 'bg-red-500',
    'orange' => 'bg-orange-500',
    'amber' => 'bg-amber-400',
];

$defaultSlides = [
    [
        'quote' => 'Program Sahabat Masjid sangat membantu jamaah kami di pelosok. Pelaksanaannya profesional dan tulus sampai ke tujuan.',
        'name' => 'Ustaz Imran',
        'role' => 'Mitra masjid — Sumbawa',
        'image' => 'https://images.unsplash.com/photo-1585102644122-bf805edd45cc?auto=format&fit=crop&w=1200&q=85',
        'avatar' => 'emerald',
    ],
    [
        'quote' => 'Berkat Beasiswa Fajar, anak saya bisa kembali bersekolah. Yayasan ini bukan sekadar bantuan, tapi keluarga yang menemani perjalanan kami.',
        'name' => 'Ibu Rahma',
        'role' => 'Penerima manfaat — Lombok',
        'image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1200&q=85',
        'avatar' => 'red',
    ],
    [
        'quote' => 'Saya bisa melihat langsung ke mana donasi saya pergi. Transparansi inilah yang membuat saya terus berdonasi setiap bulan.',
        'name' => 'Pak Anwar',
        'role' => 'Donatur sejak 2019',
        'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=85',
        'avatar' => 'orange',
    ],
    [
        'quote' => 'Mengajar anak-anak desa lewat Yayasan Fajar mengubah cara saya memandang hidup. Kebahagiaan mereka adalah energi terbaik.',
        'name' => 'Sari Putri',
        'role' => 'Relawan Pendidikan',
        'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85',
        'avatar' => 'amber',
    ],
];

$slides = [];
$colors = ['emerald', 'red', 'orange', 'amber'];
foreach ($testimonials as $i => $item) {
    $img = trim((string) ($item['slide_image'] ?? ''));
    if ($img === '' && ! empty($item['photo'])) {
        $imgPath = (string) $item['photo'];
        $img = preg_match('#^https?://#i', $imgPath) === 1 ? $imgPath : base_url($imgPath);
    }
    if ($img === '') {
        $img = $defaultSlides[$i % 4]['image'] ?? $defaultSlides[0]['image'];
    }

    $avatarKey = trim((string) ($item['avatar_color'] ?? ''));
    if ($avatarKey === '' || ! isset($avatarMap[$avatarKey])) {
        $avatarKey = $colors[$i % 4];
    }

    $slides[] = [
        'id' => (int) ($item['id'] ?? 0),
        'quote' => trim((string) ($item['content'] ?? '')),
        'name' => trim((string) ($item['name'] ?? 'Mitra Yayasan')),
        'role' => trim((string) ($item['role'] ?? 'Mitra Yayasan Fajar')),
        'image' => $img,
        'avatar' => $avatarKey,
    ];
}

if (count($slides) < 4) {
    $slides = $defaultSlides;
} else {
    $slides = array_slice($slides, 0, 4);
}

$active = $slides[0];
$activeAvatarClass = $avatarMap[$active['avatar']] ?? 'bg-emerald-500';
?>
<section id="testimoni" class="scroll-mt-24 <?= $withTopGap ? 'pt-10 md:pt-12' : 'pt-4 md:pt-6' ?> pb-16 md:pb-20 lg:pb-24">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="yf-reveal rounded-[2rem] border border-orange-100/70 bg-white/95 px-6 py-7 shadow-sm md:px-10 md:py-9">
            <div class="yf-about-stats-row">
                <div class="yf-about-stat-cell flex flex-col items-center text-center">
                    <p class="yf-stat-gradient text-4xl font-extrabold leading-none md:text-5xl"><?= esc($statDonatur) ?></p>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Donatur setia</p>
                </div>
                <div class="yf-about-stat-cell flex flex-col items-center text-center">
                    <p class="yf-stat-gradient text-4xl font-extrabold leading-none md:text-5xl"><?= esc($statPenerima) ?></p>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Penerima manfaat</p>
                </div>
                <div class="yf-about-stat-cell flex flex-col items-center text-center">
                    <p class="yf-stat-gradient text-4xl font-extrabold leading-none md:text-5xl"><?= esc($statProgram) ?></p>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Program aktif</p>
                </div>
                <div class="yf-about-stat-cell flex flex-col items-center text-center">
                    <p class="yf-stat-gradient text-4xl font-extrabold leading-none md:text-5xl"><?= esc($statTahun) ?></p>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Tahun mengabdi</p>
                </div>
            </div>
        </div>

        <div
            class="js-testimonial-carousel yf-testimonial-card yf-reveal yf-reveal-delay-2 relative mt-10 overflow-hidden rounded-[2rem] border border-orange-100/70 bg-white p-6 shadow-sm md:p-10 lg:p-12"
            data-slides="<?= esc(json_encode($slides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'attr') ?>"
            data-avatar-map="<?= esc(json_encode($avatarMap, JSON_UNESCAPED_UNICODE), 'attr') ?>"
        >
            <div class="yf-testimonial-glow pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full md:h-72 md:w-72" aria-hidden="true"></div>

            <div class="relative z-[1] grid items-center gap-8 md:gap-10 lg:grid-cols-[1.08fr_0.92fr] lg:gap-12">
                <div class="min-w-0">
                    <span class="inline-flex text-6xl font-serif font-extrabold leading-none text-rose-200 md:text-7xl" aria-hidden="true">&ldquo;</span>
                    <blockquote class="js-testi-quote -mt-3 text-xl font-extrabold leading-snug text-slate-900 transition-opacity duration-300 md:text-3xl lg:text-[2rem] lg:leading-tight">
                        <?= esc($active['quote']) ?>
                    </blockquote>

                    <div class="mt-8 flex items-center gap-3">
                        <span class="js-testi-avatar inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full text-white shadow-md <?= esc($activeAvatarClass, 'attr') ?>">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="js-testi-name text-base font-bold text-slate-900 md:text-lg"><?= esc($active['name']) ?></p>
                            <p class="js-testi-role text-sm text-slate-500"><?= esc($active['role']) ?></p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <button type="button" class="js-testi-prev inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-lg text-slate-600 shadow-sm transition hover:border-orange-200 hover:text-orange-500" aria-label="Testimoni sebelumnya">
                            <span aria-hidden="true">&#8249;</span>
                        </button>
                        <button type="button" class="js-testi-next yf-btn-donate-gradient inline-flex h-11 w-11 items-center justify-center rounded-full text-lg shadow-md" aria-label="Testimoni berikutnya">
                            <span aria-hidden="true">&#8250;</span>
                        </button>
                        <div class="js-testi-dots ml-1 flex items-center gap-1.5" role="tablist" aria-label="Pilih testimoni"></div>
                    </div>
                </div>

                <div class="min-w-0 overflow-hidden rounded-[1.75rem] md:rounded-[2rem]">
                    <div class="yf-admin-media-wrap">
                        <img
                            class="js-testi-image aspect-[4/3] w-full object-cover transition-opacity duration-500 md:aspect-[5/4] lg:min-h-[340px]"
                            src="<?= esc($active['image']) ?>"
                            alt="<?= esc($active['name']) ?>"
                            loading="lazy"
                            width="640"
                            height="480"
                        >
                        <?= admin_field_edit([
                            'target' => 'testimonial',
                            'entityId' => (int) ($active['id'] ?? 0),
                            'label' => 'Edit testimoni',
                            'class' => 'js-testi-inline-edit',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

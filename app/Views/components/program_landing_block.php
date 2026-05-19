<?php
$s = $settings ?? [];
$programs = $programs ?? [];
$isStandaloneProgramPage = $isStandaloneProgramPage ?? false;

$sectionPad = $isStandaloneProgramPage
    ? 'scroll-mt-24 pt-28 pb-16 md:pt-32 md:pb-20 lg:pt-36 lg:pb-24'
    : 'scroll-mt-24 py-16 md:py-20 lg:py-24';

$kicker = $s['program_kicker'] ?? 'PROGRAM & KEGIATAN';
$headRaw = $s['program_headline'] ?? 'Tiga pilar gerakan, satu tujuan.';
$hlPhrase = $s['program_highlight'] ?? 'satu tujuan';

$safeHead = esc($headRaw);
$headHtml = preg_match('/' . preg_quote($hlPhrase, '/') . '/u', $headRaw)
    ? preg_replace('/' . preg_quote($hlPhrase, '/') . '/u', '<span class="yf-text-gradient">' . esc($hlPhrase) . '</span>', $safeHead, 1)
    : $safeHead;

$defaultImages = [
    'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=900&q=85',
    'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=85',
    'https://images.unsplash.com/photo-1585102644122-bf805edd45cc?auto=format&fit=crop&w=900&q=85',
];

$icons = [
    '<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
    '<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>',
    '<svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.4 7.2h7.6l-6 4.8 2.3 7L12 16.8 5.7 21l2.3-7-6-4.8h7.6L12 2z"/></svg>',
];
?>
<section id="program" class="yf-program-section <?= $sectionPad ?>">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="yf-reveal flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-red-500 md:text-sm"><?= esc($kicker) ?></p>
                <h2 class="mt-3 max-w-3xl text-3xl font-extrabold leading-tight tracking-tight text-slate-900 md:text-4xl lg:text-[2.65rem]">
                    <?= $headHtml ?>
                </h2>
            </div>
            <a href="<?= site_url('/donasi') ?>" class="inline-flex shrink-0 items-center gap-1 text-sm font-bold text-red-600 transition hover:text-red-700 md:pb-1">
                Dukung program <span aria-hidden="true">→</span>
            </a>
        </div>

        <?php if ($programs === []): ?>
            <p class="mt-12 text-center text-slate-600 md:text-lg">Program akan segera diumumkan. Terima kasih atas dukungan Anda.</p>
            <p class="mt-4 text-center">
                <a href="<?= site_url('/donasi') ?>" class="yf-btn-donate-gradient inline-flex rounded-full px-6 py-3 text-sm font-bold">Donasi</a>
            </p>
        <?php else: ?>
            <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3 lg:gap-10">
                <?php foreach ($programs as $idx => $program): ?>
                    <?php
                    $imgPath = trim((string) ($program['image'] ?? ''));
                    if ($imgPath === '') {
                        $src = $defaultImages[$idx % count($defaultImages)] ?? $defaultImages[0];
                    } elseif (preg_match('#^https?://#i', $imgPath) === 1) {
                        $src = $imgPath;
                    } else {
                        $src = base_url($imgPath);
                    }
                    $badge = trim((string) ($program['card_badge'] ?? ''));
                    $iconIdx = $idx % count($icons);
                    ?>
                    <article class="yf-reveal yf-card-lift group relative flex flex-col overflow-hidden rounded-3xl border border-orange-100/60 bg-white shadow-lg shadow-orange-100/40 transition hover:shadow-xl" style="--yf-delay:<?= min($idx, 3) * 0.1 ?>s">
                        <div class="relative">
                            <div class="yf-admin-media-wrap aspect-[16/11] overflow-hidden">
                                <img src="<?= esc($src) ?>" alt="<?= esc($program['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" width="640" height="440">
                                <?= admin_field_edit([
                                    'target' => 'program',
                                    'entityId' => (int) $program['id'],
                                    'label' => 'Edit program',
                                ]) ?>
                            </div>
                            <?php if ($badge !== ''): ?>
                                <span class="absolute left-4 top-4 z-[1] rounded-full border border-white/80 bg-white/95 px-3 py-1 text-xs font-bold text-slate-800 shadow-sm"><?= esc($badge) ?></span>
                            <?php endif; ?>
                            <span class="absolute bottom-0 left-1/2 z-[2] flex h-14 w-14 -translate-x-1/2 translate-y-1/2 items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-400 shadow-lg shadow-orange-300/50 ring-4 ring-white" aria-hidden="true">
                                <?= $icons[$iconIdx] ?>
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col px-6 pb-6 pt-10">
                            <h3 class="text-xl font-extrabold text-slate-900"><?= esc($program['title']) ?></h3>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600 md:text-base"><?= esc($program['summary'] ?? '') ?></p>
                            <a href="<?= site_url('program/' . $program['slug']) ?>" class="mt-5 inline-flex items-center gap-1 text-sm font-bold text-red-600 hover:text-red-700">
                                Detail program <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

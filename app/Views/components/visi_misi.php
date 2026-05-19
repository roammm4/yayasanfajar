<?php
$s = $settings ?? [];

$visionHead = $s['vision_headline'] ?? 'Menjadi cahaya kebaikan yang menerangi setiap pelosok negeri.';
$visionHl = $s['vision_highlight'] ?? 'negeri.';
$visionLead = trim((string) ($s['vision_lead'] ?? ''));
if ($visionLead === '' && ! empty($s['vision_content'])) {
    $visionLead = trim((string) $s['vision_content']);
}
if ($visionLead === '') {
    $visionLead = 'Mewujudkan masyarakat Indonesia yang berdaya, berilmu, dan berbagi — dimulai dari satu langkah kecil yang konsisten, bersama-sama.';
}

$items = array_values(array_filter([
    trim((string) ($s['mission_item_1'] ?? '')),
    trim((string) ($s['mission_item_2'] ?? '')),
    trim((string) ($s['mission_item_3'] ?? '')),
    trim((string) ($s['mission_item_4'] ?? '')),
], static fn ($v) => $v !== ''));

if (count($items) < 4 && ! empty($s['mission_content'])) {
    $parts = preg_split('/\r\n|\r|\n/', trim((string) $s['mission_content']));
    $parts = array_values(array_filter(array_map('trim', $parts ?: [])));
    foreach ($parts as $p) {
        if (count($items) >= 4) {
            break;
        }
        if ($p !== '') {
            $items[] = $p;
        }
    }
}

if (count($items) < 4) {
    $items = [
        'Memberikan akses pendidikan yang layak bagi anak prasejahtera.',
        'Menyalurkan bantuan sosial yang tepat sasaran dan transparan.',
        'Memberdayakan komunitas melalui program berkelanjutan.',
        'Membangun ekosistem keummatan yang inklusif dan kokoh.',
    ];
}

$safeVision = esc($visionHead);
$visionHtml = preg_match('/' . preg_quote($visionHl, '/') . '/u', $visionHead)
    ? preg_replace('/' . preg_quote($visionHl, '/') . '/u', '<span class="yf-text-gradient">' . esc($visionHl) . '</span>', $safeVision, 1)
    : $safeVision;
?>
<section id="visi-misi" class="yf-dark-section relative scroll-mt-24 overflow-hidden py-16 md:py-24 lg:py-28">
    <div class="yf-dark-glow yf-dark-glow-tr" aria-hidden="true"></div>
    <div class="yf-dark-glow yf-dark-glow-bl" aria-hidden="true"></div>

    <div class="relative z-[1] mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="grid gap-14 lg:grid-cols-2 lg:gap-16 xl:gap-24">
            <div class="yf-reveal">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-500/30 bg-white/5 px-3 py-1.5 backdrop-blur-sm">
                    <span class="text-amber-400" aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2" fill="currentColor" stroke="none"/></svg>
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Visi</span>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight text-white md:text-4xl lg:text-[2.65rem]">
                    <?= $visionHtml ?>
                </h2>
                <p class="mt-5 text-base leading-relaxed text-slate-400 md:text-lg">
                    <?= esc($visionLead) ?>
                </p>
            </div>

            <div class="yf-reveal yf-reveal-delay-2">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-500/30 bg-white/5 px-3 py-1.5 backdrop-blur-sm">
                    <span class="text-amber-400" aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2" fill="currentColor" stroke="none"/></svg>
                    </span>
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Misi</span>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <?php foreach ($items as $mission): ?>
                        <article class="rounded-2xl border border-white/10 bg-white/[0.06] p-5 shadow-lg backdrop-blur-sm md:p-6">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-400/20 text-amber-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <p class="mt-4 text-sm font-medium leading-relaxed text-white/95 md:text-base">
                                <?= esc($mission) ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

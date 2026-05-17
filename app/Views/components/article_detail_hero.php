<?php
helper('article');

$article = $article ?? [];
$category = trim((string) ($article['category'] ?? '')) !== '' ? trim((string) $article['category']) : 'Artikel';
$author = trim((string) ($article['author'] ?? '')) !== '' ? trim((string) $article['author']) : 'Tim Redaksi Fajar';
$heroImage = article_thumbnail_url(
    $article['thumbnail'] ?? null,
    article_default_thumbnail($category)
);
$dateLong = article_date_label($article['published_at'] ?? null, false);
?>
<section class="yf-article-detail-hero relative scroll-mt-24 overflow-hidden pt-24 md:pt-28">
    <div class="absolute inset-0" aria-hidden="true">
        <img
            src="<?= esc($heroImage) ?>"
            alt=""
            class="h-full w-full scale-105 object-cover blur-[2px]"
        >
        <div class="yf-article-detail-hero-overlay absolute inset-0"></div>
    </div>

    <div class="relative z-10 mx-auto w-full max-w-[90rem] px-5 pb-12 sm:px-8 md:pb-16 lg:px-10 lg:pb-20 xl:px-14">
        <div class="max-w-3xl">
            <a href="<?= site_url('/artikel') ?>" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-700 transition hover:text-orange-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Semua Artikel
            </a>

            <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-600">
                <span class="yf-article-card-category rounded-full px-3 py-1 text-xs font-bold"><?= esc($category) ?></span>
                <?php if ($dateLong !== ''): ?>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <?= esc($dateLong) ?>
                    </span>
                <?php endif; ?>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <?= esc($author) ?>
                </span>
            </div>

            <h1 class="mt-5 text-3xl font-extrabold leading-[1.12] tracking-tight text-slate-900 sm:text-4xl md:text-[2.65rem] lg:text-5xl lg:leading-[1.08]">
                <?= esc($article['title'] ?? '') ?>
            </h1>

            <?php if (trim((string) ($article['excerpt'] ?? '')) !== ''): ?>
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 md:text-lg">
                    <?= esc($article['excerpt']) ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
helper(['article', 'admin']);

$article = $featuredArticle ?? null;
$showSection = ($article !== null && $article !== []) || is_admin();

if (! $showSection) {
    return;
}
?>
<section class="yf-articles-featured pb-10 md:pb-14 lg:pb-16" aria-labelledby="featured-article-heading">

    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <?php if ($article === null || $article === []): ?>
            <div class="rounded-[1.75rem] border border-dashed border-orange-200 bg-orange-50/60 px-6 py-10 text-center md:rounded-[2rem]">
                <p class="text-base font-semibold text-slate-800">Belum ada artikel featured.</p>
                <p class="mt-2 text-sm text-slate-600">Klik ikon edit untuk memilih artikel unggulan.</p>
            </div>
        <?php else:
            $detailUrl = article_detail_url($article);
            $category = trim((string) ($article['category'] ?? '')) !== '' ? trim((string) $article['category']) : 'Artikel';
            $imageUrl = article_thumbnail_url(
                $article['thumbnail'] ?? null,
                article_default_thumbnail($category)
            );
            $dateLabel = article_date_label($article['published_at'] ?? null, false);
        ?>
        <article class="yf-featured-article-card overflow-hidden rounded-[1.75rem] bg-white shadow-lg shadow-slate-200/50 md:rounded-[2rem]">
            <a href="<?= esc($detailUrl) ?>" class="group flex flex-col lg:min-h-[340px] lg:flex-row">
                <div class="relative block lg:w-[48%] xl:w-[50%] lg:min-h-[280px]">
                    <div class="yf-admin-media-wrap h-[240px] sm:h-[280px] lg:absolute lg:inset-0 lg:h-full">
                    <img
                        src="<?= esc($imageUrl) ?>"
                        alt="<?= esc($article['title'] ?? 'Artikel unggulan') ?>"
                        class="h-full w-full object-cover"
                        loading="eager"
                        width="800"
                        height="520"
                    >
                    <?= admin_field_edit([
                        'target' => 'article',
                        'entityId' => (int) ($article['id'] ?? 0),
                        'label' => 'Edit artikel featured',
                    ]) ?>
                    </div>
                </div>

                <div class="flex flex-col justify-center px-6 py-8 sm:px-8 sm:py-10 md:px-10 md:py-12 lg:w-[52%] xl:w-[50%] lg:px-12 lg:py-14">
                    <div class="flex flex-wrap items-center gap-2.5 gap-y-2">
                        <span class="yf-featured-category rounded-full px-3 py-1 text-xs font-bold"><?= esc($category) ?></span>
                        <?php if ($dateLabel !== ''): ?>
                            <span class="inline-flex items-center gap-1.5 text-sm text-slate-500">
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <?= esc($dateLabel) ?>
                            </span>
                        <?php endif; ?>
                        <span class="yf-featured-badge rounded-full px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.12em] text-white sm:text-[11px]">Featured</span>
                    </div>

                    <h2 id="featured-article-heading" class="mt-5 text-2xl font-extrabold leading-tight tracking-tight text-slate-900 transition group-hover:text-orange-600 sm:text-3xl md:text-[2rem] md:leading-[1.15]">
                        <?= esc($article['title'] ?? '') ?>
                    </h2>

                    <p class="mt-4 text-base leading-relaxed text-slate-600 md:text-lg">
                        <?= esc($article['excerpt'] ?? '') ?>
                    </p>

                    <span class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-red-500 md:text-base">
                        Baca selengkapnya
                        <svg class="h-4 w-4 md:h-5 md:w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </a>
        </article>
        <?php endif; ?>
    </div>
</section>

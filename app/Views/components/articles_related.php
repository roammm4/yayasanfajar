<?php
helper('article');

$relatedArticles = $relatedArticles ?? [];

if (count($relatedArticles) === 0) {
    return;
}
?>
<section class="yf-articles-related pb-16 md:pb-20 lg:pb-24" aria-labelledby="related-articles-heading">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <h2 id="related-articles-heading" class="text-2xl font-extrabold tracking-tight text-slate-900 md:text-3xl">
            Artikel Lainnya
        </h2>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
            <?php foreach ($relatedArticles as $relatedItem):
                $detailUrl = article_detail_url($relatedItem);
                $itemCategory = trim((string) ($relatedItem['category'] ?? '')) !== '' ? trim((string) $relatedItem['category']) : 'Artikel';
                $imageUrl = article_thumbnail_url(
                    $relatedItem['thumbnail'] ?? null,
                    article_default_thumbnail($itemCategory)
                );
                $dateLabel = article_date_label($relatedItem['published_at'] ?? null, true);
            ?>
                <a href="<?= esc($detailUrl) ?>" class="yf-article-card group flex flex-col overflow-hidden rounded-[1.35rem] bg-white shadow-sm ring-1 ring-slate-200/60 transition hover:-translate-y-0.5 hover:shadow-lg md:rounded-[1.5rem]">
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                        <img
                            src="<?= esc($imageUrl) ?>"
                            alt="<?= esc($relatedItem['title'] ?? '') ?>"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                            loading="lazy"
                            width="640"
                            height="400"
                        >
                    </div>
                    <div class="flex flex-1 flex-col p-5 md:p-6">
                        <div class="flex flex-wrap items-center gap-2 gap-y-1.5">
                            <span class="yf-article-card-category rounded-full px-2.5 py-0.5 text-[11px] font-bold"><?= esc($itemCategory) ?></span>
                            <?php if ($dateLabel !== ''): ?>
                                <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <?= esc($dateLabel) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <h3 class="mt-3 text-lg font-extrabold leading-snug text-slate-900 transition group-hover:text-orange-600 md:text-xl">
                            <?= esc($relatedItem['title'] ?? '') ?>
                        </h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

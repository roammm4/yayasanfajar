<?php
helper('article');

$article = $article ?? [];
$category = trim((string) ($article['category'] ?? '')) !== '' ? trim((string) $article['category']) : 'Artikel';
$imageUrl = article_thumbnail_url(
    $article['thumbnail'] ?? null,
    article_default_thumbnail($category)
);
$shareUrl = article_detail_url($article);
$shareTitle = (string) ($article['title'] ?? 'Artikel Yayasan Fajar');
?>
<section class="yf-article-detail-body bg-white pb-12 md:pb-16">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="mx-auto max-w-4xl">
            <div class="overflow-hidden rounded-b-[1.75rem] shadow-md ring-1 ring-slate-200/50 md:rounded-b-[2rem]">
                <img
                    src="<?= esc($imageUrl) ?>"
                    alt="<?= esc($article['title'] ?? '') ?>"
                    class="aspect-[16/9] w-full object-cover"
                    width="1200"
                    height="675"
                >
            </div>

            <div class="yf-article-prose mx-auto mt-10 max-w-3xl md:mt-12">
                <?= $article['content'] ?? '' ?>
            </div>

            <div class="mx-auto mt-10 flex max-w-3xl flex-col gap-4 border-t border-slate-200 pt-8 sm:flex-row sm:items-center sm:justify-between md:mt-12">
                <a href="<?= site_url('/artikel') ?>" class="inline-flex items-center gap-2 text-sm font-bold text-red-500 transition hover:text-red-600 md:text-base">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke daftar artikel
                </a>
                <button
                    type="button"
                    class="yf-article-share inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                    data-yf-share
                    data-share-url="<?= esc($shareUrl) ?>"
                    data-share-title="<?= esc($shareTitle) ?>"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    Bagikan
                </button>
            </div>
        </div>
    </div>
</section>

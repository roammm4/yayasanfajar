<?php
helper('article');

$articleItems = $articleItems ?? $articles ?? [];
$pager = $pager ?? null;
$activeCategory = $activeCategory ?? '';
$categoryFilters = $categoryFilters ?? article_category_filters();
?>
<section class="yf-articles-list yf-admin-section relative pb-16 md:pb-20 lg:pb-24" aria-label="Daftar artikel">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <nav class="flex flex-wrap gap-2.5 sm:gap-3" aria-label="Filter kategori artikel">
            <?php foreach ($categoryFilters as $slug => $label):
                $isActive = $activeCategory === $slug;
                $href = $slug === '' ? site_url('/artikel') : site_url('/artikel?kategori=' . $slug);
            ?>
                <a
                    href="<?= esc($href) ?>"
                    class="<?= $isActive ? 'yf-article-filter yf-article-filter-active' : 'yf-article-filter' ?>"
                    <?= $isActive ? 'aria-current="page"' : '' ?>
                ><?= esc($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <?php if (count($articleItems) === 0): ?>
            <p class="mt-10 rounded-2xl border border-slate-200/80 bg-white/90 px-6 py-12 text-center text-slate-600">
                Tidak ada artikel pada kategori ini.
            </p>
        <?php else: ?>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                <?php foreach ($articleItems as $item):
                    $detailUrl = article_detail_url($item);
                    $itemCategory = trim((string) ($item['category'] ?? '')) !== '' ? trim((string) $item['category']) : 'Artikel';
                    $imageUrl = article_thumbnail_url(
                        $item['thumbnail'] ?? null,
                        article_default_thumbnail($itemCategory)
                    );
                    $dateLabel = article_date_label($item['published_at'] ?? null, true);
                ?>
                    <div class="relative">
                    <a href="<?= esc($detailUrl) ?>" class="yf-article-card group flex flex-col overflow-hidden rounded-[1.35rem] bg-white shadow-sm ring-1 ring-slate-200/60 transition hover:-translate-y-0.5 hover:shadow-lg md:rounded-[1.5rem]">
                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                            <div class="yf-admin-media-wrap h-full">
                            <img
                                src="<?= esc($imageUrl) ?>"
                                alt="<?= esc($item['title'] ?? '') ?>"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                loading="lazy"
                                width="640"
                                height="400"
                            >
                            <?= admin_field_edit([
                                'target' => 'article',
                                'entityId' => (int) $item['id'],
                                'label' => 'Edit artikel',
                            ]) ?>
                            </div>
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
                            <h2 class="mt-3 text-lg font-extrabold leading-snug text-slate-900 transition group-hover:text-orange-600 md:text-xl">
                                <?= esc($item['title'] ?? '') ?>
                            </h2>
                        </div>
                    </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($pager !== null && $pager->getPageCount() > 1): ?>
                <div class="mt-10 flex justify-center">
                    <?= $pager->links('default', 'default_full', ['kategori' => $activeCategory !== '' ? $activeCategory : null]) ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

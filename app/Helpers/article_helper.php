<?php

if (! function_exists('article_category_filters')) {
    /**
     * @return array<string, string> slug => label
     */
    function article_category_filters(): array
    {
        return [
            '' => 'Semua',
            'pendidikan' => 'Pendidikan',
            'sosial' => 'Sosial',
            'keumatan' => 'Keumatan',
            'internal' => 'Internal',
        ];
    }
}

if (! function_exists('article_category_label_from_slug')) {
    function article_category_label_from_slug(string $slug): ?string
    {
        $filters = article_category_filters();

        return $filters[$slug] ?? null;
    }
}

if (! function_exists('article_category_slug')) {
    function article_category_slug(?string $category): string
    {
        $category = trim((string) $category);
        if ($category === '') {
            return '';
        }

        $slug = strtolower($category);
        $slug = str_replace([' ', '&'], ['-', ''], $slug);
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug) ?? '';

        return $slug;
    }
}

if (! function_exists('article_thumbnail_url')) {
    function article_thumbnail_url(?string $thumbnail, string $fallback = ''): string
    {
        $thumb = trim((string) $thumbnail);
        if ($thumb !== '') {
            return str_starts_with($thumb, 'http') ? $thumb : base_url($thumb);
        }

        if ($fallback !== '') {
            return $fallback;
        }

        return 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773f?auto=format&fit=crop&w=800&q=80';
    }
}

if (! function_exists('article_default_thumbnail')) {
    function article_default_thumbnail(?string $category): string
    {
        $slug = article_category_slug($category);

        return match ($slug) {
            'pendidikan' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80',
            'sosial' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=800&q=80',
            'keumatan' => 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=800&q=80',
            'internal' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=800&q=80',
            default => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773f?auto=format&fit=crop&w=800&q=80',
        };
    }
}

if (! function_exists('article_date_label')) {
    function article_date_label(?string $publishedAt, bool $shortMonth = false): string
    {
        if (empty($publishedAt)) {
            return '';
        }

        $ts = strtotime((string) $publishedAt);
        if ($ts === false) {
            return '';
        }

        if ($shortMonth) {
            return date('j M Y', $ts);
        }

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return (int) date('j', $ts) . ' ' . ($months[(int) date('n', $ts)] ?? date('F', $ts)) . ' ' . date('Y', $ts);
    }
}

if (! function_exists('article_detail_url')) {
    function article_detail_url(array $article): string
    {
        $slug = trim((string) ($article['slug'] ?? ''));

        return $slug !== '' ? site_url('artikel/' . $slug) : site_url('/artikel');
    }
}

if (! function_exists('article_fetch_random_related')) {
    /**
     * Ambil artikel acak selain artikel yang sedang dibuka.
     *
     * @return list<array<string, mixed>>
     */
    function article_fetch_random_related(int $excludeId, int $limit = 3): array
    {
        $limit = max(1, min($limit, 12));

        return (new \App\Models\ArticleModel())
            ->where('is_published', 1)
            ->where('id !=', $excludeId)
            ->orderBy('RAND()', '', false)
            ->findAll($limit);
    }
}

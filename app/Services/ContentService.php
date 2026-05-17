<?php

namespace App\Services;

use App\Models\ArticleModel;
use App\Models\ProgramModel;
use App\Models\SettingModel;
use App\Models\TestimonialModel;
use Config\Services;

class ContentService
{
    public function homePayload(): array
    {
        $cache = Services::cache();
        $cacheKey = 'home_payload_v3';
        $ttl = 180;
        $data = $cache->get($cacheKey);

        if (is_array($data)) {
            return $data;
        }

        $settings = (new SettingModel())->first() ?? [];
        $programs = (new ProgramModel())
            ->where('is_published', 1)
            ->orderBy('id', 'ASC')
            ->findAll(6);
        $articles = (new ArticleModel())
            ->where('is_published', 1)
            ->orderBy('published_at', 'DESC')
            ->findAll(3);
        $testimonials = (new TestimonialModel())
            ->where('is_published', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll(4);

        $data = [
            'settings' => $settings,
            'programs' => $programs,
            'articles' => $articles,
            'testimonials' => $testimonials,
            'stats' => [
                'program_count' => (new ProgramModel())->where('is_published', 1)->countAllResults(),
                'article_count' => (new ArticleModel())->where('is_published', 1)->countAllResults(),
                'donation_count' => (int) db_connect()->table('donations')->countAllResults(),
            ],
        ];

        $cache->save($cacheKey, $data, $ttl);
        return $data;
    }
}

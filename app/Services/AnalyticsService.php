<?php

namespace App\Services;

use CodeIgniter\HTTP\RequestInterface;

class AnalyticsService
{
    public function recordFromRequest(RequestInterface $request): void
    {
        if (! method_exists($request, 'getUri')) {
            return;
        }

        $path = trim($request->getUri()->getPath(), '/');
        if ($path === '' || $path === '/') {
            $this->record('home');
            return;
        }

        if (str_starts_with($path, 'admin')) {
            return;
        }

        if ($path === 'donasi') {
            $this->record('donation');
            return;
        }

        if ($path === 'artikel') {
            $this->record('article_list');
            return;
        }

        if (str_starts_with($path, 'artikel/')) {
            $slug = substr($path, strlen('artikel/'));
            $article = (new \App\Models\ArticleModel())
                ->select('id')
                ->where('slug', $slug)
                ->where('is_published', 1)
                ->first();
            $this->record('article_detail', $article ? (int) $article['id'] : null);
            return;
        }

        if ($path === 'program') {
            $this->record('program_list');
            return;
        }

        if (str_starts_with($path, 'program/')) {
            $slug = substr($path, strlen('program/'));
            $program = (new \App\Models\ProgramModel())
                ->select('id')
                ->where('slug', $slug)
                ->where('is_published', 1)
                ->first();
            $this->record('program_detail', null, $program ? (int) $program['id'] : null);
            return;
        }

        if ($path === 'kontak') {
            $this->record('contact');
        }
    }

    public function record(string $pageType, ?int $articleId = null, ?int $programId = null): void
    {
        $request = service('request');
        $sessionId = session_id() ?: 'guest';
        $ip = $request->getIPAddress();
        $visitorHash = hash('sha256', $sessionId . '|' . $ip);

        $db = db_connect();
        $db->table('page_analytics')->insert([
            'page_type' => $pageType,
            'article_id' => $articleId,
            'program_id' => $programId,
            'visitor_hash' => $visitorHash,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function dashboardPayload(): array
    {
        $db = db_connect();
        $since30 = date('Y-m-d H:i:s', strtotime('-30 days'));
        $since7 = date('Y-m-d H:i:s', strtotime('-7 days'));

        $siteTypes = ['home', 'program_list', 'program_detail', 'article_list', 'article_detail', 'contact'];

        $total30 = (int) $db->table('page_analytics')
            ->whereIn('page_type', $siteTypes)
            ->where('created_at >=', $since30)
            ->countAllResults();

        $total7 = (int) $db->table('page_analytics')
            ->whereIn('page_type', $siteTypes)
            ->where('created_at >=', $since7)
            ->countAllResults();

        $donation30 = (int) $db->table('page_analytics')
            ->where('page_type', 'donation')
            ->where('created_at >=', $since30)
            ->countAllResults();

        $donation7 = (int) $db->table('page_analytics')
            ->where('page_type', 'donation')
            ->where('created_at >=', $since7)
            ->countAllResults();

        $dailyRows = $db->table('page_analytics')
            ->select('DATE(created_at) as day, COUNT(*) as hits')
            ->whereIn('page_type', $siteTypes)
            ->where('created_at >=', $since30)
            ->groupBy('DATE(created_at)')
            ->orderBy('day', 'ASC')
            ->get()
            ->getResultArray();

        $donationDaily = $db->table('page_analytics')
            ->select('DATE(created_at) as day, COUNT(*) as hits')
            ->where('page_type', 'donation')
            ->where('created_at >=', $since30)
            ->groupBy('DATE(created_at)')
            ->orderBy('day', 'ASC')
            ->get()
            ->getResultArray();

        $articleViews = $db->table('page_analytics pa')
            ->select('pa.article_id, a.title, a.slug, COUNT(*) as views')
            ->join('articles a', 'a.id = pa.article_id', 'inner')
            ->where('pa.page_type', 'article_detail')
            ->where('pa.created_at >=', $since30)
            ->groupBy('pa.article_id, a.title, a.slug')
            ->orderBy('views', 'DESC')
            ->limit(15)
            ->get()
            ->getResultArray();

        return [
            'total30' => $total30,
            'total7' => $total7,
            'donation30' => $donation30,
            'donation7' => $donation7,
            'dailySite' => $this->fillDailySeries($dailyRows, 30),
            'dailyDonation' => $this->fillDailySeries($donationDaily, 30),
            'articleViews' => $articleViews,
        ];
    }

    private function fillDailySeries(array $rows, int $days): array
    {
        $map = [];
        foreach ($rows as $row) {
            $map[(string) $row['day']] = (int) $row['hits'];
        }

        $labels = [];
        $values = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('d/m', strtotime($day));
            $values[] = $map[$day] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}

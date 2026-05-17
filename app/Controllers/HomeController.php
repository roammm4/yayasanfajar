<?php

namespace App\Controllers;

use App\Services\ContentService;

class HomeController extends BaseController
{
    public function index(): string
    {
        $content = (new ContentService())->homePayload();
        $etag = md5(json_encode($content));
        $this->response->setHeader('ETag', $etag);
        $this->response->setHeader('Cache-Control', 'public, max-age=120, stale-while-revalidate=300');

        return view('pages/home', $content + ['metaTitle' => 'Yayasan Fajar']);
    }
}

<?php

namespace App\Controllers\Admin;

use App\Models\SettingModel;
use Config\Services;

class SettingController extends BaseAdminController
{
    public function edit(): string
    {
        return $this->view('settings/form', [
            'metaTitle' => 'Pengaturan Yayasan',
            'item' => (new SettingModel())->first(),
        ]);
    }

    public function update()
    {
        $rules = [
            'hero_badge' => 'permit_empty|max_length[150]',
            'hero_title' => 'permit_empty|max_length[200]',
            'hero_description' => 'permit_empty|max_length[2000]',
            'hero_image_url' => 'permit_empty|max_length[500]',
            'cta_text' => 'permit_empty|max_length[100]',
            'about_kicker' => 'permit_empty|max_length[120]',
            'about_headline' => 'permit_empty|max_length[300]',
            'about_highlight' => 'permit_empty|max_length[80]',
            'about_image_url' => 'permit_empty|max_length[500]',
            'about_volunteers' => 'permit_empty|max_length[40]',
            'about_year' => 'permit_empty|max_length[10]',
            'about_year_caption' => 'permit_empty|max_length[500]',
            'about_feature_1' => 'permit_empty|max_length[100]',
            'about_feature_2' => 'permit_empty|max_length[100]',
            'about_feature_3' => 'permit_empty|max_length[100]',
            'about_content' => 'permit_empty',
            'vision_content' => 'permit_empty',
            'vision_headline' => 'permit_empty|max_length[320]',
            'vision_highlight' => 'permit_empty|max_length[80]',
            'vision_lead' => 'permit_empty',
            'mission_content' => 'permit_empty',
            'mission_item_1' => 'permit_empty|max_length[500]',
            'mission_item_2' => 'permit_empty|max_length[500]',
            'mission_item_3' => 'permit_empty|max_length[500]',
            'mission_item_4' => 'permit_empty|max_length[500]',
            'program_kicker' => 'permit_empty|max_length[120]',
            'program_headline' => 'permit_empty|max_length[300]',
            'program_highlight' => 'permit_empty|max_length[120]',
            'stat_donatur' => 'permit_empty|max_length[30]',
            'stat_penerima' => 'permit_empty|max_length[30]',
            'stat_program' => 'permit_empty|max_length[30]',
            'stat_tahun' => 'permit_empty|max_length[30]',
            'cta_kicker' => 'permit_empty|max_length[120]',
            'cta_title' => 'permit_empty|max_length[200]',
            'cta_highlight' => 'permit_empty|max_length[120]',
            'cta_description' => 'permit_empty|max_length[500]',
            'cta_bg_image_url' => 'permit_empty|max_length[500]',
            'contact_kicker' => 'permit_empty|max_length[120]',
            'contact_headline' => 'permit_empty|max_length[300]',
            'contact_highlight' => 'permit_empty|max_length[80]',
            'contact_lead' => 'permit_empty|max_length[1000]',
            'contact_map_embed_url' => 'permit_empty|max_length[500]',
            'contact_address' => 'permit_empty|max_length[255]',
            'contact_wa' => 'permit_empty|max_length[30]',
            'contact_email' => 'permit_empty|valid_email|max_length[120]',
            'footer_description' => 'permit_empty|max_length[2000]',
            'footer_legal_note' => 'permit_empty|max_length[255]',
            'social_instagram_url' => 'permit_empty|max_length[255]',
            'social_facebook_url' => 'permit_empty|max_length[255]',
            'social_youtube_url' => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new SettingModel();
        $item = $model->first();
        $payload = [
            'hero_badge' => $this->request->getPost('hero_badge'),
            'hero_title' => $this->request->getPost('hero_title'),
            'hero_description' => $this->request->getPost('hero_description'),
            'hero_image_url' => $this->request->getPost('hero_image_url'),
            'cta_text' => $this->request->getPost('cta_text'),
            'about_kicker' => $this->request->getPost('about_kicker'),
            'about_headline' => $this->request->getPost('about_headline'),
            'about_highlight' => $this->request->getPost('about_highlight'),
            'about_image_url' => $this->request->getPost('about_image_url'),
            'about_volunteers' => $this->request->getPost('about_volunteers'),
            'about_year' => $this->request->getPost('about_year'),
            'about_year_caption' => $this->request->getPost('about_year_caption'),
            'about_feature_1' => $this->request->getPost('about_feature_1'),
            'about_feature_2' => $this->request->getPost('about_feature_2'),
            'about_feature_3' => $this->request->getPost('about_feature_3'),
            'about_content' => $this->request->getPost('about_content'),
            'vision_content' => $this->request->getPost('vision_content'),
            'vision_headline' => $this->request->getPost('vision_headline'),
            'vision_highlight' => $this->request->getPost('vision_highlight'),
            'vision_lead' => $this->request->getPost('vision_lead'),
            'mission_content' => $this->request->getPost('mission_content'),
            'mission_item_1' => $this->request->getPost('mission_item_1'),
            'mission_item_2' => $this->request->getPost('mission_item_2'),
            'mission_item_3' => $this->request->getPost('mission_item_3'),
            'mission_item_4' => $this->request->getPost('mission_item_4'),
            'program_kicker' => $this->request->getPost('program_kicker'),
            'program_headline' => $this->request->getPost('program_headline'),
            'program_highlight' => $this->request->getPost('program_highlight'),
            'stat_donatur' => $this->request->getPost('stat_donatur'),
            'stat_penerima' => $this->request->getPost('stat_penerima'),
            'stat_program' => $this->request->getPost('stat_program'),
            'stat_tahun' => $this->request->getPost('stat_tahun'),
            'cta_kicker' => $this->request->getPost('cta_kicker'),
            'cta_title' => $this->request->getPost('cta_title'),
            'cta_highlight' => $this->request->getPost('cta_highlight'),
            'cta_description' => $this->request->getPost('cta_description'),
            'cta_bg_image_url' => $this->request->getPost('cta_bg_image_url'),
            'contact_kicker' => $this->request->getPost('contact_kicker'),
            'contact_headline' => $this->request->getPost('contact_headline'),
            'contact_highlight' => $this->request->getPost('contact_highlight'),
            'contact_lead' => $this->request->getPost('contact_lead'),
            'contact_map_embed_url' => $this->request->getPost('contact_map_embed_url'),
            'contact_address' => $this->request->getPost('contact_address'),
            'contact_wa' => $this->request->getPost('contact_wa'),
            'contact_email' => $this->request->getPost('contact_email'),
            'footer_description' => $this->request->getPost('footer_description'),
            'footer_legal_note' => $this->request->getPost('footer_legal_note'),
            'social_instagram_url' => $this->request->getPost('social_instagram_url'),
            'social_facebook_url' => $this->request->getPost('social_facebook_url'),
            'social_youtube_url' => $this->request->getPost('social_youtube_url'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($item) {
            $model->update($item['id'], $payload);
        } else {
            $model->insert($payload);
        }

        Services::cache()->delete('home_payload_v3');

        return redirect()->to('/admin/settings')->with('success', 'Pengaturan berhasil disimpan.');
    }
}

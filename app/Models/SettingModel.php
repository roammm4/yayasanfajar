<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'hero_badge',
        'hero_title',
        'hero_description',
        'hero_image_url',
        'cta_text',
        'about_content',
        'about_kicker',
        'about_headline',
        'about_highlight',
        'about_image_url',
        'about_volunteers',
        'about_year',
        'about_year_caption',
        'about_feature_1',
        'about_feature_2',
        'about_feature_3',
        'vision_content',
        'vision_headline',
        'vision_highlight',
        'vision_lead',
        'mission_content',
        'mission_item_1',
        'mission_item_2',
        'mission_item_3',
        'mission_item_4',
        'program_kicker',
        'program_headline',
        'program_highlight',
        'stat_donatur',
        'stat_penerima',
        'stat_program',
        'stat_tahun',
        'cta_kicker',
        'cta_title',
        'cta_highlight',
        'cta_description',
        'cta_bg_image_url',
        'contact_kicker',
        'contact_headline',
        'contact_highlight',
        'contact_lead',
        'contact_map_embed_url',
        'contact_address',
        'contact_wa',
        'contact_email',
        'footer_description',
        'footer_legal_note',
        'social_instagram_url',
        'social_facebook_url',
        'social_youtube_url',
        'donation_kicker',
        'donation_headline',
        'donation_lead',
        'donation_sidebar_image_url',
        'donation_sidebar_percent',
        'donation_sidebar_text',
        'donation_qris_image_url',
        'updated_at',
    ];
}

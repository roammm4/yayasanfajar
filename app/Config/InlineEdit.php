<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class InlineEdit extends BaseConfig
{
    /**
     * @var array<string, array{title: string, deletable: bool, fields: list<array{name: string, label: string, type: string, setting?: string}>}>
     */
    public array $targets = [
        'hero' => [
            'title' => 'Hero — Gambar & Konten',
            'deletable' => false,
            'fields' => [
                ['name' => 'hero_image_url', 'label' => 'Gambar', 'type' => 'image', 'setting' => 'hero_image_url'],
                ['name' => 'hero_title', 'label' => 'Judul', 'type' => 'text', 'setting' => 'hero_title'],
                ['name' => 'hero_description', 'label' => 'Deskripsi', 'type' => 'textarea', 'setting' => 'hero_description'],
            ],
        ],
        'about' => [
            'title' => 'Tentang — Gambar & Konten',
            'deletable' => false,
            'fields' => [
                ['name' => 'about_image_url', 'label' => 'Gambar', 'type' => 'image', 'setting' => 'about_image_url'],
                ['name' => 'about_headline', 'label' => 'Judul', 'type' => 'text', 'setting' => 'about_headline'],
                ['name' => 'about_content', 'label' => 'Isi', 'type' => 'textarea', 'setting' => 'about_content'],
            ],
        ],
        'cta' => [
            'title' => 'CTA Banner — Gambar & Konten',
            'deletable' => false,
            'fields' => [
                ['name' => 'cta_bg_image_url', 'label' => 'Gambar latar', 'type' => 'image', 'setting' => 'cta_bg_image_url'],
                ['name' => 'cta_title', 'label' => 'Judul', 'type' => 'text', 'setting' => 'cta_title'],
                ['name' => 'cta_description', 'label' => 'Deskripsi', 'type' => 'textarea', 'setting' => 'cta_description'],
            ],
        ],
        'contact_address' => [
            'title' => 'Alamat Yayasan',
            'deletable' => false,
            'fields' => [
                ['name' => 'contact_address', 'label' => 'Alamat', 'type' => 'textarea', 'setting' => 'contact_address'],
            ],
        ],
        'contact_phone' => [
            'title' => 'Telepon / WhatsApp',
            'deletable' => false,
            'fields' => [
                ['name' => 'contact_wa', 'label' => 'Nomor (format 628...)', 'type' => 'text', 'setting' => 'contact_wa'],
            ],
        ],
        'contact_email' => [
            'title' => 'Email Yayasan',
            'deletable' => false,
            'fields' => [
                ['name' => 'contact_email', 'label' => 'Email', 'type' => 'text', 'setting' => 'contact_email'],
            ],
        ],
        'contact_map' => [
            'title' => 'Lokasi / Peta',
            'deletable' => false,
            'fields' => [
                ['name' => 'contact_map_embed_url', 'label' => 'URL embed Google Maps', 'type' => 'url', 'setting' => 'contact_map_embed_url'],
                ['name' => 'contact_address', 'label' => 'Alamat (untuk peta otomatis jika embed kosong)', 'type' => 'textarea', 'setting' => 'contact_address'],
            ],
        ],
        'program' => [
            'title' => 'Program',
            'deletable' => true,
            'entity' => 'program',
            'fields' => [
                ['name' => 'image', 'label' => 'Gambar', 'type' => 'image'],
                ['name' => 'title', 'label' => 'Judul', 'type' => 'text'],
                ['name' => 'summary', 'label' => 'Ringkasan', 'type' => 'textarea'],
                ['name' => 'description', 'label' => 'Deskripsi lengkap', 'type' => 'textarea'],
            ],
        ],
        'testimonial' => [
            'title' => 'Testimoni',
            'deletable' => true,
            'entity' => 'testimonial',
            'fields' => [
                ['name' => 'slide_image', 'label' => 'Gambar', 'type' => 'image'],
                ['name' => 'content', 'label' => 'Kutipan', 'type' => 'textarea'],
                ['name' => 'name', 'label' => 'Nama', 'type' => 'text'],
                ['name' => 'role', 'label' => 'Peran / lokasi', 'type' => 'text'],
            ],
        ],
        'article' => [
            'title' => 'Artikel',
            'deletable' => true,
            'entity' => 'article',
            'fields' => [
                ['name' => 'thumbnail', 'label' => 'Gambar', 'type' => 'image'],
                ['name' => 'title', 'label' => 'Judul', 'type' => 'text'],
                ['name' => 'category', 'label' => 'Kategori', 'type' => 'text'],
                ['name' => 'author', 'label' => 'Penulis', 'type' => 'text'],
                ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea'],
                ['name' => 'content', 'label' => 'Konten', 'type' => 'textarea'],
                ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
                ['name' => 'is_published', 'label' => 'Publish', 'type' => 'select', 'options' => ['1' => 'Publish', '0' => 'Draft']],
            ],
        ],
    ];
}

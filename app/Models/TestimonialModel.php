<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table = 'testimonials';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'photo',
        'role',
        'slide_image',
        'avatar_color',
        'sort_order',
        'content',
        'is_published',
        'created_at',
        'updated_at',
    ];

    protected array $casts = [
        'id' => 'integer',
        'is_published' => 'integer',
    ];
}

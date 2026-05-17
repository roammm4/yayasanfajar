<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table = 'articles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'category',
        'author',
        'is_featured',
        'is_published',
        'published_at',
        'created_at',
        'updated_at',
    ];

    protected array $casts = [
        'id' => 'integer',
        'is_published' => 'integer',
        'is_featured' => 'integer',
    ];
}

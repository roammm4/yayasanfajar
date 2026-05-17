<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgramModel extends Model
{
    protected $table = 'programs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title',
        'slug',
        'summary',
        'description',
        'image',
        'card_badge',
        'is_published',
        'created_at',
        'updated_at',
    ];

    protected array $casts = [
        'id' => 'integer',
        'is_published' => 'integer',
    ];
}

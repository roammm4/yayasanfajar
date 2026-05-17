<?php

namespace App\Models;

use CodeIgniter\Model;

class LegalDocModel extends Model
{
    protected $table = 'legal_docs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'title',
        'file_path',
        'file_type',
        'created_at',
    ];
}

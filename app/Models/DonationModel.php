<?php

namespace App\Models;

use CodeIgniter\Model;

class DonationModel extends Model
{
    protected $table = 'donations';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'amount',
        'message',
        'payment_method',
        'program_slug',
        'status',
        'created_at',
    ];
}

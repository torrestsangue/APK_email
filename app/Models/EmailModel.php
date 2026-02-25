<?php

namespace App\Models;

use CodeIgniter\Model;

class EmailModel extends Model
{
    protected $table = 'emails';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'sujet',
        'contenu',
        'statut',
        'scheduled_at'
    ];

    protected $useTimestamps = false; 
}

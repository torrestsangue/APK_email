<?php

namespace App\Models;

use CodeIgniter\Model;

class EmailLogModel extends Model
{
    protected $table = 'email_logs';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'email_id',
        'adresse',
        'statut',
        'erreur'
    ];

    protected $useTimestamps = false;
}
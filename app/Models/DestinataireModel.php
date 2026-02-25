<?php

namespace App\Models;

use CodeIgniter\Model;

class DestinataireModel extends Model
{
    protected $table = 'destinataires';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'email_id',
        'adresse',
        'type'
    ];

    protected $useTimestamps = false;
}
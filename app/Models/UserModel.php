<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';        // Nom de la table
    protected $primaryKey = 'id';      // Clé primaire

    protected $allowedFields = [
        'nom',
        'email',
        'password',
        'role'
    ];

    protected $useTimestamps = false;  // Tu utilises created_at automatique SQL
}

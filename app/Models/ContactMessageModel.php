<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactMessageModel extends Model
{
    protected $table         = 'contact_messages';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'email', 'subject', 'message', 'ip_address'];
    protected $validationRules = [
        'name'    => 'required|min_length[2]|max_length[160]',
        'email'   => 'required|valid_email',
        'subject' => 'required|max_length[190]',
        'message' => 'required|min_length[10]',
    ];
}

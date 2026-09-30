<?php

namespace App\Models;

use CodeIgniter\Model;

class AboutModel extends Model
{
    protected $table         = 'about';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'content', 'biography', 'education', 'career_summary', 'personal_statement',
    ];
    protected $validationRules = [
        'title' => 'required|max_length[190]',
    ];
}

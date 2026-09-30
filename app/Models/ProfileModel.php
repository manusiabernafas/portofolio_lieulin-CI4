<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfileModel extends Model
{
    protected $table         = 'profile';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name', 'title', 'short_description', 'email', 'location', 'photo',
        'resume_file', 'availability', 'hero_badge', 'starburst_text', 'circular_words',
    ];
    protected $validationRules = [
        'name'  => 'required|min_length[2]|max_length[160]',
        'title' => 'required|max_length[190]',
        'email' => 'permit_empty|valid_email',
    ];
}

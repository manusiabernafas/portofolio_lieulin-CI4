<?php

namespace App\Models;

use CodeIgniter\Model;

class SocialLinkModel extends Model
{
    protected $table         = 'social_links';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['platform', 'url', 'icon', 'display_order', 'published'];
    protected $validationRules = [
        'platform' => 'required|max_length[80]',
        'url'      => 'required|max_length[255]',
    ];

    public function published(): array
    {
        return $this->where('published', 1)->orderBy('display_order', 'ASC')->findAll();
    }
}

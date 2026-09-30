<?php

namespace App\Models;

use CodeIgniter\Model;

class SoftwareModel extends Model
{
    protected $table         = 'software';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name', 'category', 'description', 'logo', 'website', 'usage_level', 'display_order', 'published',
    ];
    protected $validationRules = [
        'name'    => 'required|max_length[120]',
        'website' => 'permit_empty|valid_url_strict',
    ];

    public function published(): array
    {
        return $this->where('published', 1)->orderBy('display_order', 'ASC')->findAll();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class SkillModel extends Model
{
    protected $table         = 'skills';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'category', 'level', 'percentage', 'icon', 'display_order', 'published'];
    protected $validationRules = [
        'name'     => 'required|max_length[120]',
        'category' => 'required|max_length[80]',
        'level'    => 'permit_empty|integer',
    ];

    public function published(): array
    {
        return $this->where('published', 1)->orderBy('display_order', 'ASC')->findAll();
    }
}

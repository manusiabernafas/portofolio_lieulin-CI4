<?php

namespace App\Models;

use CodeIgniter\Model;

class ExperienceModel extends Model
{
    protected $table         = 'experiences';
    protected $primaryKey    = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'position', 'company', 'location', 'start_date', 'end_date',
        'description', 'company_logo', 'display_order', 'published',
    ];
    protected $validationRules = [
        'position' => 'required|max_length[190]',
        'company'  => 'required|max_length[190]',
    ];

    public function published(): array
    {
        return $this->where('published', 1)->orderBy('display_order', 'ASC')->orderBy('start_date', 'DESC')->findAll();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectCaseStudyModel extends Model
{
    protected $table         = 'project_case_studies';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['project_id', 'image', 'caption', 'display_order'];
    protected $validationRules = [
        'project_id' => 'required|is_natural_no_zero',
        'image'      => 'required|max_length[255]',
    ];

    public function forProject(int $projectId): array
    {
        return $this->where('project_id', $projectId)->orderBy('display_order', 'ASC')->findAll();
    }
}

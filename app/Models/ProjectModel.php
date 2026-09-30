<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table          = 'projects';
    protected $primaryKey     = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'title', 'slug', 'short_description', 'full_description', 'thumbnail',
        'case_study_image', 'category', 'client', 'role', 'project_date',
        'technologies', 'challenge', 'process', 'solution', 'result',
        'live_url', 'repository_url', 'featured', 'published', 'display_order',
    ];
    protected $validationRules = [
        'title' => 'required|max_length[190]',
        'slug'  => 'required|max_length[190]|alpha_dash',
    ];

    public function published(?string $category = null, bool $featuredOnly = false): array
    {
        $builder = $this->where('published', 1);
        if ($category) {
            $builder->where('category', $category);
        }
        if ($featuredOnly) {
            $builder->where('featured', 1);
        }

        return $builder->orderBy('display_order', 'ASC')->orderBy('project_date', 'DESC')->findAll();
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->where('published', 1)->where('slug', $slug)->first();
    }
}

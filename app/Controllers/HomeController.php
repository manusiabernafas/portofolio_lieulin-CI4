<?php

namespace App\Controllers;

use App\Models\ExperienceModel;
use App\Models\ProjectModel;
use App\Models\SkillModel;
use App\Models\SoftwareModel;

class HomeController extends BaseController
{
    public function index()
    {
        $projects = model(ProjectModel::class)->published(null, true);
        $skills   = model(SkillModel::class)->published();
        $software = model(SoftwareModel::class)->published();
        $experience = model(ExperienceModel::class)->published();

        $grouped = [];
        foreach ($skills as $skill) {
            $grouped[$skill['category']][] = $skill;
        }

        return $this->render('home', [
            'pageTitle'       => ($this->site['profile']['name'] ?? 'Portfolio') . ' — Home',
            'metaDescription' => $this->site['profile']['short_description'] ?? '',
            'projects'        => $projects,
            'skillGroups'     => $grouped,
            'software'        => $software,
            'experiences'     => array_slice($experience, 0, 3),
        ]);
    }
}

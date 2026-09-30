<?php

namespace App\Controllers;

use App\Models\AboutModel;
use App\Models\ExperienceModel;
use App\Models\SkillModel;

class AboutController extends BaseController
{
    public function index()
    {
        return $this->render('about', [
            'pageTitle'       => 'About — ' . ($this->site['profile']['name'] ?? 'Portfolio'),
            'metaDescription' => 'Biography, education, and approach.',
            'about'           => model(AboutModel::class)->first() ?? [],
            'experiences'     => model(ExperienceModel::class)->published(),
            'skills'          => model(SkillModel::class)->published(),
        ]);
    }
}

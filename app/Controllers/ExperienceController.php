<?php

namespace App\Controllers;

use App\Models\ExperienceModel;

class ExperienceController extends BaseController
{
    public function index()
    {
        return $this->render('experience', [
            'pageTitle'       => 'Experience — ' . ($this->site['profile']['name'] ?? 'Portfolio'),
            'metaDescription' => 'Roles, companies, and the work in between.',
            'experiences'     => model(ExperienceModel::class)->published(),
        ]);
    }
}

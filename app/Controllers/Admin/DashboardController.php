<?php

namespace App\Controllers\Admin;

use App\Models\ContactMessageModel;
use App\Models\ExperienceModel;
use App\Models\ProjectModel;
use App\Models\SkillModel;
use App\Models\SoftwareModel;

class DashboardController extends AdminBaseController
{
    public function index()
    {
        return $this->admin('admin/dashboard', [
            'pageTitle' => 'Dashboard',
            'counts'    => [
                'projects'    => model(ProjectModel::class)->countAllResults(),
                'skills'      => model(SkillModel::class)->countAllResults(),
                'experiences' => model(ExperienceModel::class)->countAllResults(),
                'software'    => model(SoftwareModel::class)->countAllResults(),
                'messages'    => model(ContactMessageModel::class)->countAllResults(),
            ],
        ]);
    }
}

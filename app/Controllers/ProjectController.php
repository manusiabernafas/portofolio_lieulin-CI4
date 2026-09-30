<?php

namespace App\Controllers;

use App\Models\ProjectCaseStudyModel;
use App\Models\ProjectImageModel;
use App\Models\ProjectModel;

class ProjectController extends BaseController
{
    public function index()
    {
        $category = $this->request->getGet('category');
        $projects = model(ProjectModel::class)->published($category ?: null);

        return $this->render('projects/index', [
            'pageTitle'       => 'Projects — ' . ($this->site['profile']['name'] ?? 'Portfolio'),
            'metaDescription' => 'Selected product and brand work.',
            'projects'        => $projects,
            'activeCategory'  => $category,
        ]);
    }

    public function show(string $slug)
    {
        $project = model(ProjectModel::class)->findBySlug($slug);
        if (! $project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $gallery = model(ProjectImageModel::class)->forProject((int) $project['id']);
        $cases   = model(ProjectCaseStudyModel::class)->forProject((int) $project['id']);

        return $this->render('projects/detail', [
            'pageTitle'       => $project['title'] . ' — Case Study',
            'metaDescription' => $project['short_description'] ?? '',
            'ogImage'         => upload_url($project['thumbnail'] ?? null, 'projects'),
            'project'         => $project,
            'gallery'         => $gallery,
            'caseStudies'     => $cases,
        ]);
    }

    public function caseStudies(int $id)
    {
        $project = model(ProjectModel::class)->where('published', 1)->find($id);
        if (! $project) {
            return $this->response->setStatusCode(404)->setJSON(['images' => []]);
        }

        $rows = model(ProjectCaseStudyModel::class)->forProject($id);
        $images = [];

        if ($project['case_study_image'] && ! $rows) {
            $rows[] = [
                'image'   => $project['case_study_image'],
                'caption' => $project['title'] . ' Case Study',
            ];
        }

        foreach ($rows as $row) {
            $images[] = [
                'url'     => upload_url($row['image'], 'projects/case-study'),
                'caption' => $row['caption'] ?? ($project['title'] . ' Case Study'),
                'alt'     => $project['title'] . ' Case Study',
            ];
        }

        return $this->response->setJSON([
            'title'  => $project['title'],
            'images' => $images,
        ]);
    }
}

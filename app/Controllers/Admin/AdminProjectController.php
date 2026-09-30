<?php

namespace App\Controllers\Admin;

use App\Libraries\UploadService;
use App\Models\ProjectCaseStudyModel;
use App\Models\ProjectImageModel;
use App\Models\ProjectModel;

class AdminProjectController extends AdminBaseController
{
    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = trim((string) $this->request->getGet('category'));
        $status   = $this->request->getGet('status');

        $model = model(ProjectModel::class)->orderBy('display_order', 'ASC');
        if ($q !== '') {
            $model->groupStart()->like('title', $q)->orLike('client', $q)->orLike('category', $q)->groupEnd();
        }
        if ($category !== '') {
            $model->where('category', $category);
        }
        if ($status === 'published') {
            $model->where('published', 1);
        } elseif ($status === 'draft') {
            $model->where('published', 0);
        }

        return $this->admin('admin/projects/index', [
            'pageTitle' => 'Projects',
            'items'     => $model->paginate(10),
            'pager'     => $model->pager,
            'q'         => $q,
            'category'  => $category,
            'status'    => $status,
        ]);
    }

    public function create()
    {
        return $this->admin('admin/projects/form', [
            'pageTitle'   => 'New Project',
            'item'        => [],
            'gallery'     => [],
            'caseStudies' => [],
        ]);
    }

    public function store()
    {
        return $this->save();
    }

    public function edit(int $id)
    {
        $item = model(ProjectModel::class)->find($id);
        if (! $item) {
            return redirect()->to('/admin/projects')->with('error', 'Not found.');
        }

        return $this->admin('admin/projects/form', [
            'pageTitle'   => 'Edit Project',
            'item'        => $item,
            'gallery'     => model(ProjectImageModel::class)->forProject($id),
            'caseStudies' => model(ProjectCaseStudyModel::class)->forProject($id),
        ]);
    }

    public function update(int $id)
    {
        return $this->save($id);
    }

    public function delete(int $id)
    {
        $uploads = new UploadService();
        $project = model(ProjectModel::class)->find($id);
        if ($project) {
            $uploads->delete($project['thumbnail'] ?? null, 'projects');
            $uploads->delete($project['case_study_image'] ?? null, 'projects/case-study');
            foreach (model(ProjectImageModel::class)->forProject($id) as $img) {
                $uploads->delete($img['image'], 'projects/gallery');
            }
            foreach (model(ProjectCaseStudyModel::class)->forProject($id) as $img) {
                $uploads->delete($img['image'], 'projects/case-study');
            }
            model(ProjectModel::class)->delete($id);
        }

        return redirect()->to('/admin/projects')->with('success', 'Project removed.');
    }

    public function reorder()
    {
        return $this->reorderTable(ProjectModel::class);
    }

    public function deleteCaseStudy(int $id)
    {
        $row = model(ProjectCaseStudyModel::class)->find($id);
        if ($row) {
            (new UploadService())->delete($row['image'], 'projects/case-study');
            model(ProjectCaseStudyModel::class)->delete($id, true);
        }

        return redirect()->back()->with('success', 'Case study image removed.');
    }

    public function deleteGallery(int $id)
    {
        $row = model(ProjectImageModel::class)->find($id);
        if ($row) {
            (new UploadService())->delete($row['image'], 'projects/gallery');
            model(ProjectImageModel::class)->delete($id, true);
        }

        return redirect()->back()->with('success', 'Gallery image removed.');
    }

    private function save(?int $id = null)
    {
        $model = model(ProjectModel::class);
        $data  = $this->request->getPost([
            'title', 'slug', 'short_description', 'full_description', 'category', 'client',
            'role', 'project_date', 'technologies', 'challenge', 'process', 'solution',
            'result', 'live_url', 'repository_url', 'display_order',
        ]);
        $data['featured']      = $this->request->getPost('featured') ? 1 : 0;
        $data['published']     = $this->request->getPost('published') ? 1 : 0;
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        $data['slug']          = $data['slug'] ?: url_title((string) $data['title'], '-', true);

        $uploads = new UploadService();
        $thumb   = $this->request->getFile('thumbnail');
        if ($thumb && $thumb->isValid() && ! $thumb->hasMoved()) {
            try {
                $data['thumbnail'] = $uploads->storeImage($thumb, 'projects', 2_097_152);
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        $cover = $this->request->getFile('case_study_image');
        if ($cover && $cover->isValid() && ! $cover->hasMoved()) {
            try {
                $data['case_study_image'] = $uploads->storeImage($cover, 'projects/case-study', 8_388_608);
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        if ($id) {
            if (! $model->update($id, $data)) {
                return redirect()->back()->withInput()->with('errors', $model->errors());
            }
            $projectId = $id;
        } else {
            if (! $model->insert($data)) {
                return redirect()->back()->withInput()->with('errors', $model->errors());
            }
            $projectId = (int) $model->getInsertID();
        }

        $this->storeMany($uploads, $projectId, 'gallery', 'projects/gallery', ProjectImageModel::class);
        $this->storeMany($uploads, $projectId, 'case_studies', 'projects/case-study', ProjectCaseStudyModel::class);

        return redirect()->to('/admin/projects/' . $projectId . '/edit')->with('success', 'Project saved.');
    }

    private function storeMany(UploadService $uploads, int $projectId, string $field, string $folder, string $modelClass): void
    {
        $files    = $this->request->getFileMultiple($field) ?? [];
        $captions = $this->request->getPost($field . '_captions') ?? [];
        $model    = model($modelClass);
        $order    = count($model->forProject($projectId));

        foreach ($files as $i => $file) {
            if (! $file || ! $file->isValid() || $file->hasMoved()) {
                continue;
            }

            try {
                $name = $uploads->storeImage($file, $folder, 8_388_608);
            } catch (\Throwable) {
                continue;
            }

            $model->insert([
                'project_id'    => $projectId,
                'image'         => $name,
                'caption'       => $captions[$i] ?? '',
                'display_order' => ++$order,
            ]);
        }

        $orders = $this->request->getPost($field . '_order') ?? [];
        if (is_array($orders)) {
            foreach ($orders as $rowId => $pos) {
                $model->update((int) $rowId, ['display_order' => (int) $pos]);
            }
        }
    }
}

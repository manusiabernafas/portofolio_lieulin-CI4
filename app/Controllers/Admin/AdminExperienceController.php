<?php

namespace App\Controllers\Admin;

use App\Libraries\UploadService;
use App\Models\ExperienceModel;

class AdminExperienceController extends AdminBaseController
{
    public function index()
    {
        return $this->admin('admin/experience/index', [
            'pageTitle' => 'Experience',
            'items'     => model(ExperienceModel::class)->orderBy('display_order', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->admin('admin/experience/form', [
            'pageTitle' => 'New Experience',
            'item'      => [],
        ]);
    }

    public function store()
    {
        return $this->save();
    }

    public function edit(int $id)
    {
        $item = model(ExperienceModel::class)->find($id);
        if (! $item) {
            return redirect()->to('/admin/experience')->with('error', 'Not found.');
        }

        return $this->admin('admin/experience/form', [
            'pageTitle' => 'Edit Experience',
            'item'      => $item,
        ]);
    }

    public function update(int $id)
    {
        return $this->save($id);
    }

    public function delete(int $id)
    {
        $model = model(ExperienceModel::class);
        $item  = $model->find($id);
        if ($item) {
            (new UploadService())->delete($item['company_logo'] ?? null, 'experience');
            $model->delete($id);
        }

        return redirect()->to('/admin/experience')->with('success', 'Experience removed.');
    }

    public function reorder()
    {
        return $this->reorderTable(ExperienceModel::class);
    }

    private function save(?int $id = null)
    {
        $model = model(ExperienceModel::class);
        $item  = $id ? $model->find($id) : [];
        $data  = $this->request->getPost([
            'position', 'company', 'location', 'start_date', 'end_date', 'description', 'display_order',
        ]);
        $data['published']     = $this->request->getPost('published') ? 1 : 0;
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        $data['end_date']      = $data['end_date'] ?: null;

        $file = $this->request->getFile('company_logo');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            try {
                $data['company_logo'] = (new UploadService())->storeImage($file, 'experience', 1_048_576, true, 512);
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        if ($id) {
            if (! $model->update($id, $data)) {
                return redirect()->back()->withInput()->with('errors', $model->errors());
            }
        } else {
            if (! $model->insert($data)) {
                return redirect()->back()->withInput()->with('errors', $model->errors());
            }
        }

        return redirect()->to('/admin/experience')->with('success', 'Experience saved.');
    }
}

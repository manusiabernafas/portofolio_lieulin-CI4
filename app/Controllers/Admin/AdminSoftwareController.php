<?php

namespace App\Controllers\Admin;

use App\Libraries\UploadService;
use App\Models\SoftwareModel;

class AdminSoftwareController extends AdminBaseController
{
    public function index()
    {
        return $this->admin('admin/software/index', [
            'pageTitle' => 'Software',
            'items'     => model(SoftwareModel::class)->orderBy('display_order', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->admin('admin/software/form', ['pageTitle' => 'New Software', 'item' => []]);
    }

    public function store()
    {
        return $this->save();
    }

    public function edit(int $id)
    {
        $item = model(SoftwareModel::class)->find($id);

        return $item
            ? $this->admin('admin/software/form', ['pageTitle' => 'Edit Software', 'item' => $item])
            : redirect()->to('/admin/software')->with('error', 'Not found.');
    }

    public function update(int $id)
    {
        return $this->save($id);
    }

    public function delete(int $id)
    {
        $item = model(SoftwareModel::class)->find($id);
        if ($item) {
            (new UploadService())->delete($item['logo'] ?? null, 'software');
            model(SoftwareModel::class)->delete($id, true);
        }

        return redirect()->to('/admin/software')->with('success', 'Software removed.');
    }

    public function reorder()
    {
        return $this->reorderTable(SoftwareModel::class);
    }

    private function save(?int $id = null)
    {
        $model = model(SoftwareModel::class);
        $item  = $id ? $model->find($id) : [];
        $data  = $this->request->getPost(['name', 'category', 'description', 'website', 'usage_level', 'display_order']);
        $data['published'] = $this->request->getPost('published') ? 1 : 0;

        $file = $this->request->getFile('logo');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            try {
                $data['logo'] = (new UploadService())->storeImage($file, 'software', 1_048_576, true, 512);
                if ($item['logo'] ?? null) {
                    (new UploadService())->delete($item['logo'], 'software');
                }
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        if ($this->request->getPost('delete_logo') && ($item['logo'] ?? null)) {
            (new UploadService())->delete($item['logo'], 'software');
            $data['logo'] = null;
        }

        $ok = $id ? $model->update($id, $data) : $model->insert($data);
        if (! $ok) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('/admin/software')->with('success', 'Software saved.');
    }
}

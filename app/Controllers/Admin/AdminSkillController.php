<?php

namespace App\Controllers\Admin;

use App\Models\SkillModel;

class AdminSkillController extends AdminBaseController
{
    public function index()
    {
        return $this->admin('admin/skills/index', [
            'pageTitle' => 'Skills',
            'items'     => model(SkillModel::class)->orderBy('display_order', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->admin('admin/skills/form', ['pageTitle' => 'New Skill', 'item' => []]);
    }

    public function store()
    {
        return $this->save();
    }

    public function edit(int $id)
    {
        $item = model(SkillModel::class)->find($id);

        return $item
            ? $this->admin('admin/skills/form', ['pageTitle' => 'Edit Skill', 'item' => $item])
            : redirect()->to('/admin/skills')->with('error', 'Not found.');
    }

    public function update(int $id)
    {
        return $this->save($id);
    }

    public function delete(int $id)
    {
        model(SkillModel::class)->delete($id, true);

        return redirect()->to('/admin/skills')->with('success', 'Skill removed.');
    }

    public function reorder()
    {
        return $this->reorderTable(SkillModel::class);
    }

    private function save(?int $id = null)
    {
        $model = model(SkillModel::class);
        $data  = $this->request->getPost(['name', 'category', 'level', 'percentage', 'icon', 'display_order']);
        $data['published'] = $this->request->getPost('published') ? 1 : 0;

        if ($id) {
            $ok = $model->update($id, $data);
        } else {
            $ok = $model->insert($data);
        }

        if (! $ok) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('/admin/skills')->with('success', 'Skill saved.');
    }
}

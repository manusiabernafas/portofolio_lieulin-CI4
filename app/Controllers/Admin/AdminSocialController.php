<?php

namespace App\Controllers\Admin;

use App\Models\SocialLinkModel;

class AdminSocialController extends AdminBaseController
{
    public function index()
    {
        return $this->admin('admin/social/index', [
            'pageTitle' => 'Social Media',
            'items'     => model(SocialLinkModel::class)->orderBy('display_order', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $model = model(SocialLinkModel::class);
        $data  = $this->request->getPost(['platform', 'url', 'icon', 'display_order']);
        $data['published'] = 1;
        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('/admin/social')->with('success', 'Link added.');
    }

    public function update(int $id)
    {
        $model = model(SocialLinkModel::class);
        $data  = $this->request->getPost(['platform', 'url', 'icon', 'display_order']);
        $data['published'] = $this->request->getPost('published') ? 1 : 0;
        $model->update($id, $data);

        return redirect()->to('/admin/social')->with('success', 'Link updated.');
    }

    public function delete(int $id)
    {
        model(SocialLinkModel::class)->delete($id, true);

        return redirect()->to('/admin/social')->with('success', 'Link removed.');
    }

    public function reorder()
    {
        return $this->reorderTable(SocialLinkModel::class);
    }
}

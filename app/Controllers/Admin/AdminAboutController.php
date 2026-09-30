<?php

namespace App\Controllers\Admin;

use App\Models\AboutModel;

class AdminAboutController extends AdminBaseController
{
    public function index()
    {
        return $this->admin('admin/about', [
            'pageTitle' => 'About',
            'item'      => model(AboutModel::class)->first() ?? [],
        ]);
    }

    public function update()
    {
        $model = model(AboutModel::class);
        $item  = $model->first();
        $data  = $this->request->getPost([
            'title', 'content', 'biography', 'education', 'career_summary', 'personal_statement',
        ]);

        if ($item) {
            $model->update($item['id'], $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/about')->with('success', 'About content saved.');
    }
}

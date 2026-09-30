<?php

namespace App\Controllers\Admin;

use App\Models\ContactMessageModel;

class AdminMessageController extends AdminBaseController
{
    public function index()
    {
        $model = model(ContactMessageModel::class)->orderBy('created_at', 'DESC');

        return $this->admin('admin/messages/index', [
            'pageTitle' => 'Contact Messages',
            'items'     => $model->paginate(15),
            'pager'     => $model->pager,
        ]);
    }

    public function delete(int $id)
    {
        model(ContactMessageModel::class)->delete($id);

        return redirect()->to('/admin/messages')->with('success', 'Message deleted.');
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

abstract class AdminBaseController extends BaseController
{
    protected function admin(string $view, array $data = [])
    {
        $data['adminName'] = session()->get('admin_name') ?? 'Admin';

        return $this->render($view, $data, 'layouts/admin');
    }

    protected function reorderTable(string $modelClass): \CodeIgniter\HTTP\ResponseInterface
    {
        $ids = $this->request->getPost('ids');
        if (! is_array($ids)) {
            return $this->response->setStatusCode(422)->setJSON(['ok' => false]);
        }

        $model = model($modelClass);
        foreach ($ids as $i => $id) {
            $model->update((int) $id, ['display_order' => $i + 1]);
        }

        return $this->response->setJSON(['ok' => true]);
    }
}

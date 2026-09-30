<?php

namespace App\Controllers\Admin;

use App\Models\SettingsModel;
use App\Models\UserModel;

class AdminSettingsController extends AdminBaseController
{
    public function index()
    {
        return $this->admin('admin/settings', [
            'pageTitle' => 'Settings',
            'settings'  => model(SettingsModel::class)->getMap(),
        ]);
    }

    public function update()
    {
        $settings = model(SettingsModel::class);
        foreach (['site_name', 'meta_description', 'footer_note', 'contact_intro'] as $key) {
            $settings->put($key, (string) $this->request->getPost($key));
        }

        $password = (string) $this->request->getPost('new_password');
        if ($password !== '') {
            if (strlen($password) < 10) {
                return redirect()->back()->with('error', 'New password must be at least 10 characters.');
            }
            $id = (int) session()->get('admin_id');
            model(UserModel::class)->update($id, [
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        }

        return redirect()->to('/admin/settings')->with('success', 'Settings saved.');
    }
}

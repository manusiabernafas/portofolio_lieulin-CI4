<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

class AuthController extends AdminBaseController
{
    public function login()
    {
        return view('admin/login', [
            'pageTitle' => 'Admin Login',
        ]);
    }

    public function attempt()
    {
        $email    = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');
        $user     = model(UserModel::class)->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Those credentials do not match.');
        }

        session()->regenerate();
        session()->set([
            'admin_id'    => $user['id'],
            'admin_name'  => $user['name'],
            'admin_email' => $user['email'],
        ]);

        return redirect()->to('/admin')->with('success', 'Welcome back.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/admin/login')->with('success', 'You have been signed out.');
    }
}

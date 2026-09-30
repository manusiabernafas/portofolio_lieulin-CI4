<?php

namespace App\Controllers;

use App\Models\ContactMessageModel;

class ContactController extends BaseController
{
    public function index()
    {
        return $this->render('contact', [
            'pageTitle'       => 'Contact — ' . ($this->site['profile']['name'] ?? 'Portfolio'),
            'metaDescription' => 'Start a conversation about a product, a brand, or both.',
        ]);
    }

    public function submit()
    {
        $model = model(ContactMessageModel::class);
        $data  = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'subject'    => $this->request->getPost('subject'),
            'message'    => $this->request->getPost('message'),
            'ip_address' => $this->request->getIPAddress(),
        ];

        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors())->with('error', 'Please check the form and try again.');
        }

        return redirect()->to('/contact')->with('success', 'Message sent. I will reply when I can give it proper attention.');
    }
}

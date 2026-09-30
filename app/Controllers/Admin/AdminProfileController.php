<?php

namespace App\Controllers\Admin;

use App\Libraries\UploadService;
use App\Models\ProfileModel;

class AdminProfileController extends AdminBaseController
{
    public function index()
    {
        return $this->admin('admin/profile', [
            'pageTitle' => 'Profile',
            'item'      => model(ProfileModel::class)->first() ?? [],
        ]);
    }

    public function update()
    {
        $model = model(ProfileModel::class);
        $item  = $model->first();
        $data  = $this->request->getPost([
            'name', 'title', 'short_description', 'email', 'location',
            'availability', 'hero_badge', 'starburst_text', 'circular_words',
        ]);

        $uploads = new UploadService();
        $photo   = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            try {
                $data['photo'] = $uploads->storeImage($photo, 'profile', 2_097_152, true, 900);
                if ($item['photo'] ?? null) {
                    $uploads->delete($item['photo'], 'profile');
                }
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        $resume = $this->request->getFile('resume_file');
        if ($resume && $resume->isValid() && ! $resume->hasMoved()) {
            try {
                $data['resume_file'] = $uploads->storePdf($resume, 'resume');
                if ($item['resume_file'] ?? null) {
                    $uploads->delete($item['resume_file'], 'resume');
                }
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        if ($item) {
            if (! $model->update($item['id'], $data)) {
                return redirect()->back()->withInput()->with('errors', $model->errors());
            }
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/profile')->with('success', 'Profile saved. Public pages will reflect the new data.');
    }
}

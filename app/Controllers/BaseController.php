<?php

namespace App\Controllers;

use App\Models\ProfileModel;
use App\Models\SettingsModel;
use App\Models\SocialLinkModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends \CodeIgniter\Controller
{
    protected $helpers = ['form', 'url', 'portfolio'];

    protected array $site = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->site = $this->loadSite();
    }

    protected function loadSite(): array
    {
        try {
            $profile = model(ProfileModel::class)->first() ?? [];
            $social  = model(SocialLinkModel::class)->published();
            $settings = model(SettingsModel::class)->getMap();
        } catch (\Throwable) {
            $profile  = [];
            $social   = [];
            $settings = [];
        }

        return compact('profile', 'social', 'settings');
    }

    protected function render(string $view, array $data = [], string $layout = 'layouts/main')
    {
        $payload = array_merge($this->site, $data, [
            'pageTitle'       => $data['pageTitle'] ?? ($this->site['profile']['name'] ?? 'Portfolio'),
            'metaDescription' => $data['metaDescription'] ?? ($this->site['settings']['meta_description'] ?? ''),
            'canonical'       => $data['canonical'] ?? current_url(),
            'ogImage'         => $data['ogImage'] ?? upload_url($this->site['profile']['photo'] ?? null, 'profile'),
        ]);

        $payload['content'] = view($view, $payload);

        return view($layout, $payload);
    }
}

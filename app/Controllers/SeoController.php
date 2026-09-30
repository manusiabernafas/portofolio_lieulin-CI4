<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use CodeIgniter\Controller;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = [
            base_url('/'),
            base_url('about'),
            base_url('projects'),
            base_url('experience'),
            base_url('contact'),
        ];

        try {
            foreach (model(ProjectModel::class)->published() as $project) {
                $urls[] = base_url('projects/' . $project['slug']);
            }
        } catch (\Throwable) {
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $url) {
            $xml .= '<url><loc>' . htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>';
        }
        $xml .= '</urlset>';

        return $this->response->setHeader('Content-Type', 'application/xml')->setBody($xml);
    }

    public function robots()
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: " . base_url('sitemap.xml') . "\n";

        return $this->response->setHeader('Content-Type', 'text/plain')->setBody($body);
    }
}

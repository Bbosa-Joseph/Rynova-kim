<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class Services extends BaseController
{
    public function index()
    {
        try {
            $serviceModel = new ServiceModel();
            $services = $serviceModel->findAll();
        } catch (\Throwable $e) {
            $services = [];
        }

        $data = [
            'services' => $services,
            'title'    => 'Services - Tech Company',
        ];

        return view('pages/services', $data);
    }

    /**
     * Show an individual service page by slug
     */
    public function show($slug = null)
    {
        if (empty($slug)) {
            return redirect()->to('/services');
        }

        // sanitize slug to prevent path traversal
        $slug = basename($slug);

        $viewPath = APPPATH . 'Views/pages/services/' . $slug . '.php';

        if (! is_file($viewPath)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Service not found: ' . esc($slug));
        }

        $data = [
            'title' => ucwords(str_replace(['-', '_'], ' ', $slug)) . ' - Services',
        ];

        return view('pages/services/' . $slug, $data);
    }
}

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
}

<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\ProjectModel;
use App\Models\TestimonialModel;

class Home extends BaseController
{
    public function index()
    {
        try {
            $serviceModel = new ServiceModel();
            $services = $serviceModel->findAll();
        } catch (\Throwable $e) {
            $services = [];
        }

        try {
            $projectModel = new ProjectModel();
            $projects = $projectModel->findAll();
        } catch (\Throwable $e) {
            $projects = [];
        }

        try {
            $testimonialModel = new TestimonialModel();
            $testimonials = $testimonialModel->findAll();
        } catch (\Throwable $e) {
            $testimonials = [];
        }

        $data = [
            'services'     => $services,
            'projects'     => $projects,
            'testimonials' => $testimonials,
            'title'        => 'Home - Tech Company',
        ];

        return view('pages/home', $data);
    }
}

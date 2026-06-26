<?php

namespace App\Controllers;

use App\Models\TestimonialModel;

class About extends BaseController
{
    public function index()
    {
        try {
            $testimonialModel = new TestimonialModel();
            $testimonials = $testimonialModel->findAll();
        } catch (\Throwable $e) {
            $testimonials = [];
        }

        $data = [
            'testimonials' => $testimonials,
            'title'        => 'About Us - Tech Company',
        ];

        return view('pages/about', $data);
    }
}

<?php

namespace App\Controllers;

use App\Models\ProjectModel;

class Projects extends BaseController
{
    public function index()
    {
        try {
            $projectModel = new ProjectModel();
            $projects = $projectModel->findAll();
        } catch (\Throwable $e) {
            $projects = [];
        }

        $data = [
            'projects' => $projects,
            'title'    => 'Projects - Tech Company',
        ];

        return view('pages/projects', $data);
    }
}

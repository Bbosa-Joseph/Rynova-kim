<?php

namespace App\Controllers;

use App\Models\BlogModel;

class Blog extends BaseController
{
    public function index()
    {
        try {
            $blogModel = new BlogModel();
            $posts = $blogModel->findAll();
        } catch (\Throwable $e) {
            $posts = [];
        }

        $data = [
            'posts' => $posts,
            'title' => 'Blog - Tech Company',
        ];

        return view('pages/blog', $data);
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class BlogModel extends Model
{
    protected $table = 'posts';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'title',
        'slug',
        'category',
        'image',
        'excerpt',
        'content',
        'published_at'
    ];
}

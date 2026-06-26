<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table = 'services';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'title',
        'slug',
        'description',
        'icon',
        'image'
    ];
}

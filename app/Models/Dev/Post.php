<?php

namespace App\Models\Dev;

use App\Models\Base\Post as BasePost;

class Post extends BasePost
{
    protected $connection = 'dev';
}

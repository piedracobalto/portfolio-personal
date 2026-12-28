<?php

namespace App\Models\Politics;

use App\Models\Base\Post as BasePost;

class Post extends BasePost
{
    protected $connection = 'politics';
}

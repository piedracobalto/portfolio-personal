<?php

namespace App\Models\Dev;

use App\Models\Base\Category as BaseCategory;

class Category extends BaseCategory
{
    protected $connection = 'dev';
}

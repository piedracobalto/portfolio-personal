<?php

namespace App\Models\Music;

use App\Models\Base\Category as BaseCategory;

class Category extends BaseCategory
{
    protected $connection = 'music';
}

<?php

namespace App\Services;

use App\Services\BaseService;

// use App\Models\Page;

class PageService extends BaseService
{
    public function create(array $data)
    {
        return Page::create($data);
    }
}

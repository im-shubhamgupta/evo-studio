<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    
    public function store(PageRequest $request, PageService $service)
    {
        return $service->create($request->validated());
    }

}

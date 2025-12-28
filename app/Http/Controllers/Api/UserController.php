<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile()
    {
        return response()->json([
            'name' => 'Shubham Gupta',
            'role' => 'Software Developer'
        ]);
    }
}

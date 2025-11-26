<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\HomeRequest;

class HomeController extends Controller
{
    public function index(HomeRequest $request)
    {
        return redirect()->route('login');
    }
}

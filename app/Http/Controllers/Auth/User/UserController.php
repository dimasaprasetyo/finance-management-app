<?php

namespace App\Http\Controllers\Auth\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\User\GetUserResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['name' => 'User Management', 'link' => 'javascript:void(0);'],
            ['name' => 'Role']
        ];

        $request->merge([
            'per_page' => $request->length,
            'page' => $request->input('page_number', 1),
            'with_pagination' => true,
            'search_param' => $request->search['value'] ?? null,
        ]);

        $results = app('GetUserService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetUserResource($results['data']) :
            GetUserResource::collection($results['data']);

        return view('auth.user.index', [
            'breadcrumbs' => generateBreadcrumbs($breadcrumbs),
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ]);
    }

    public function store(Request $request)
    {
        app('StoreUserService')->execute($request->all());

        return redirect()->route('user.index');
    }
}

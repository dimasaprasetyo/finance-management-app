<?php

namespace App\Http\Controllers\Auth\Role;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Role\GetRoleRequest;
use App\Http\Resources\Auth\Role\GetRoleResource;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(GetRoleRequest $request)
    {
        $breadcrumbs = [
            ['name' => 'User Management', 'link' => 'javascript:void(0);'],
            ['name' => 'Role']
        ];

        $request->merge([
            'with_pagination' => false // Pastikan ini false untuk client-side
        ]);

        $results = app('GetRoleService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetRoleResource($results['data']) :
            GetRoleResource::collection($results['data']);

        return view('auth.role.index', [
            'breadcrumbs' => generateBreadcrumbs($breadcrumbs),
            'data' => $data
        ]);
    }
}

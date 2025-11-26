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
            'per_page' => $request->length,
            'page' => $request->input('page_number', 1),
            'with_pagination' => true,
            'search_param' => $request->search['value'] ?? null,
        ]);

        $results = app('GetRoleService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetRoleResource($results['data']) :
            GetRoleResource::collection($results['data']);

        return view('auth.role.index', [
            'breadcrumbs' => generateBreadcrumbs($breadcrumbs),
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ]);
    }

    public function store(Request $request)
    {
        app('StoreRoleService')->execute($request->all());

        return redirect()->route('role.index');
    }

    public function edit(Request $request)
    {
        app('UpdateRoleService')->execute($request->all());

        return redirect()->route('role.index');
    }

    public function delete(Request $request)
    {
        app('DeleteRoleService')->execute($request->all());

        return redirect()->route('role.index');
    }
}

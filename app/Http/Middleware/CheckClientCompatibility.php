<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckClientCompatibility
{
    protected $minVersion = [
        'admin' => [
            'v1' => '1.0.0',
        ],
        'frontend' => [
            'v1' => '1.0.0'
        ],
        'mobile' => [
            'v1' => '1.0.0'
        ],
    ];

    public function handle(Request $request, Closure $next)
    {
        $clientType    = $request->header('X-Client-Type');
        $clientVersion = $request->header('X-Client-Version');
        $apiVersion    = $request->route('version');

        $routePath = base_path("routes/api/{$apiVersion}/admin/admin.php");

        if (!file_exists($routePath)) {
            return response()->json([
                'success' => false,
                'message'   => "API version '$apiVersion' not found",
                // 'available' => array_keys($this->minVersion[$clientType])
            ], 404);
        }

        if (!$clientType || !$clientVersion) {
            return response()->json([
                'success' => false,
                'message'   => 'Missing client headers. Send X-Client-Type & X-Client-Version',
            ], 400);
        }

        if (!array_key_exists($clientType, $this->minVersion)) {
            return response()->json([
                'success' => false,
                'message'   => "Unknown client type: $clientType",
            ], 400);
        }

        if (!isset($this->minVersion[$clientType][$apiVersion])) {
            return response()->json([
                'success' => false,
                'message'   => "API version '$apiVersion' is not supported for client '$clientType'",
                // 'supported_version' => array_keys($this->minVersion[$clientType])
            ], 400);
        }

        $required = $this->minVersion[$clientType][$apiVersion];
        if (version_compare($clientVersion, $required, '<')) {
            return response()->json([
                'success'      => false,
                'message'        => 'Client version outdated',
                'required_min' => $required,
                'your_version' => $clientVersion,
                'client_type'  => $clientType,
                'api_version'  => $apiVersion,
            ], 426);
        }

        return $next($request);
    }
}

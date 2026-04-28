<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MappingService;

class MappingController extends Controller
{
    public function __construct(
        protected MappingService $mappingService
    ) {}

    public function assignModuleToUser(Request $request)
    {
        $request->validate([
            'user_id'   => ['required', 'uuid', 'exists:mba_masterdata_users_tbl,id'],
            'module_id' => ['required', 'uuid', 'exists:mba_masterdata_modules_tbl,id'],
        ]);

        $result = $this->mappingService->assign(
            $request->user_id,
            $request->module_id
        );

        return response()->json([
            'message' => $result['message']
        ], $result['status']);
    }

    public function revokeModuleFromUser(Request $request)
    {
        $request->validate([
            'user_id'   => ['required', 'uuid'],
            'module_id' => ['required', 'uuid'],
        ]);

        $result = $this->mappingService->revoke(
            $request->user_id,
            $request->module_id
        );

        return response()->json([
            'message' => $result['message']
        ], $result['status']);
    }

    public function getUserModules($user_id)
    {
        $result = $this->mappingService->getUserModules($user_id);

        return response()->json([
            'message' => $result['message'],
            'data' => $result['data']
        ], $result['status']);
    }
}

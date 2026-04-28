<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ModuleService;
use Illuminate\Validation\Rule;

class ModuleController extends Controller
{
    public function __construct(
        protected ModuleService $moduleService
    ) {}

    public function index()
    {
        $modules = $this->moduleService->getAll();

        return response()->json([
            'message' => 'List modules',
            'data' => $modules
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9 ]+$/'
            ],
        ]);

        $result = $this->moduleService->create($request->all());

        return response()->json([
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['status']);
    }

    public function show($id)
    {
        $result = $this->moduleService->getById($id);

        return response()->json([
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['status']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9 ]+$/',
                Rule::unique('mba_masterdata_modules_tbl', 'name')->ignore($id)
            ],
            'is_active' => ['boolean']
        ]);

        $result = $this->moduleService->update($id, $request->all());

        return response()->json([
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['status']);
    }

    public function destroy($id)
    {
        $result = $this->moduleService->delete($id);

        return response()->json([
            'message' => $result['message']
        ], $result['status']);
    }
}

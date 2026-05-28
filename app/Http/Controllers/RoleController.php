<?php

namespace App\Http\Controllers;

use App\Interfaces\ApiInterface;
use App\Models\Roles;
use App\Traits\ApiResponsePaginate;
use App\Utility\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller implements ApiInterface
{
    use ApiResponsePaginate;

    public function index(): JsonResponse
    {
        $role = Roles::paginate(10);

        return $this->paginateResponse($role, 'Data Role berhasil ditemukan');
    }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'role_name' => 'required|string',
            'description' => 'nullable',
            'slug' => 'nullable|string',
        ]);
        $data['slug'] = Str::slug($data['role_name']);
        return response()->json([
            'message' => 'Berhasil melakukan submit data !',
            'data' => Roles::create($data)
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $role = Roles::find($id);
        Utils::notFoundObject($role !== null, 'Data Role tidak di temukan!');


        return response()->json([
            'status' => true,
            'message' => 'Data Role ditemukan',
            'data' => $role
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $role = Roles::find($id);

        Utils::notFoundObject($role !== null, 'Data Role tidak di temukan!');

        $data = $request->validate([
            'role_name' => 'nullable|string',
            'description' => 'nullable',
            'slug' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['role_name']);

        $isUpdated = $role->update($data);
        // 3. Cek apakah proses update ke database GAGAL
        if (!$isUpdated) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan update data!'
            ], 500);
        }
        return response()->json([
            'message' => 'Berhasil melakukan update data !',
            'data' => $role
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $role = Roles::destroy($id);
        Utils::notFoundObject($role !== null, 'Data Role tidak di temukan!');

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Interfaces\ApiInterface;
use App\Models\Category;
use App\Traits\ApiResponsePaginate;
use App\Utility\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller implements ApiInterface
{
    use ApiResponsePaginate;
    public function index(): JsonResponse
    {
        $category = Category::paginate(10);

        return $this->paginateResponse($category, 'Data Category berhasil ditemukan');

    }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_name' => 'required|string',
            'description' => 'nullable',
        ]);

        return response()->json([
            'message' => 'Berhasil melakukan submit data !',
            'data' => Category::create($data)
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $category = Category::find($id);
        Utils::notFoundObject($category !== null, 'Data Category tidak di temukan!');


        return response()->json([
            'status' => true,
            'message' => 'Data Category ditemukan',
            'data' => $category
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $category = Category::find($id);

        Utils::notFoundObject($category !== null, 'Data Category tidak di temukan!');

        $data = $request->validate([
            'category_name' => 'nullable|string',
            'description' => 'nullable',
        ]);


        $isUpdated = $category->update($data);
        // 3. Cek apakah proses update ke database GAGAL
        if (!$isUpdated) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan update data!'
            ], 500);
        }
        return response()->json([
            'message' => 'Berhasil melakukan update data !',
            'data' => $category
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $category = Category::destroy($id);
        Utils::notFoundObject($category !== null, 'Data Category tidak di temukan!');

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Interfaces\ApiInterface;
use App\Models\Provider;
use App\Traits\ApiResponsePaginate;
use App\Utility\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProviderController extends Controller implements ApiInterface
{
    use ApiResponsePaginate;
    public function index(): JsonResponse
    {
        $provider = Provider::paginate(10);

        return $this->paginateResponse($provider, 'Data Provider berhasil ditemukan');
           
    }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'provider_name'              => 'required|string',
            'provider_type'             => 'required|string',
            'code_provider'             => 'required|string',
        ]);

        return response()->json([
            'message' => 'Berhasil melakukan submit data !',
            'data' => Provider::create($data)
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $provider = Provider::find($id);
        Utils::notFoundObject($provider !== null, 'Data Provider tidak di temukan!');


        return response()->json([
            'status'    => true,
            'message' => 'Data Provider ditemukan',
            'data' => $provider
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $provider = Provider::find($id);

        Utils::notFoundObject($provider !== null, 'Data Provider tidak di temukan!');

        $data = $request->validate([
            'provider_name'              => 'nullable|string',
            'provider_type'             => 'nullable|string',
            'code_provider'             => 'nullable|string',
            'is_active'             => 'nullable',
        ]);


        $isUpdated = $provider->update($data);
        // 3. Cek apakah proses update ke database GAGAL
        if (!$isUpdated) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan update data!',
            ], 500);
        }
        return response()->json([
            'message' => 'Berhasil melakukan update data !',
            'data' => $provider
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $provider = Provider::destroy($id);
        Utils::notFoundObject($provider !== null, 'Data Provider tidak di temukan!');

        return response()->json([
            'status'    => true,
            'message' => 'Deleted successfully'
        ], 200);
    }
}

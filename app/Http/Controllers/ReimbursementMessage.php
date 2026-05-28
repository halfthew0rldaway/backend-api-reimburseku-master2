<?php

namespace App\Http\Controllers;

use App\Interfaces\ApiInterface;
use App\Models\ReimbursementMessage as ModelsReimbursementMessage;
use App\Traits\ApiResponsePaginate;
use App\Utility\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReimbursementMessage extends Controller implements ApiInterface
{
    use ApiResponsePaginate;

    public function index(): JsonResponse
    {
        $reimburseMessage = ModelsReimbursementMessage::paginate(10);

        return $this->paginateResponse($reimburseMessage, 'Data Reimbursement Message berhasil ditemukan');
    }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'receiver_id' => 'required|exists:employees,id_employees',
            'sender_id' => 'required|exists:employees,id_employees',
            'message_content' => 'required|string'
        ]);

        return response()->json([
            'message' => 'Berhasil melakukan submit data !',
            'data' => ModelsReimbursementMessage::create($data)
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $reimburseMessage = ModelsReimbursementMessage::find($id);
        Utils::notFoundObject($reimburseMessage !== null, 'Data Reimbursement Message tidak di temukan!');


        return response()->json([
            'status' => true,
            'message' => 'Data Reimbursement Message ditemukan',
            'data' => $reimburseMessage
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $reimburseMessage = ModelsReimbursementMessage::find($id);

        Utils::notFoundObject($reimburseMessage !== null, 'Data Reimbursement Message tidak di temukan!');

        $data = $request->validate([
            'receiver_id' => 'nullable|exists:employees,id_employees',
            'sender_id' => 'nullable|exists:employees,id_employees',
            'message_content' => 'nullable|string'
        ]);


        $isUpdated = $reimburseMessage->update($data);
        // 3. Cek apakah proses update ke database GAGAL
        if (!$isUpdated) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan update data!'
            ], 500);
        }
        return response()->json([
            'message' => 'Berhasil melakukan update data !',
            'data' => $reimburseMessage
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $reimburseMessage = ModelsReimbursementMessage::destroy($id);
        Utils::notFoundObject($reimburseMessage === 1, 'Data Reimbursement Message tidak di temukan!');

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ], 200);
    }
}

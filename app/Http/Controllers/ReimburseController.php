<?php

namespace App\Http\Controllers;

use App\Enums\Action;
use App\Http\Resources\ReimbursementResource;
use App\Interfaces\ApiInterface;
use App\Models\ReimbursementRequest;
use App\Traits\ApiResponsePaginate;
use App\Utility\Utils;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use JsonException;

use function PHPUnit\Framework\isNull;

class ReimburseController extends Controller implements ApiInterface
{
    use ApiResponsePaginate;
    public function index(): JsonResponse
    {

        $reimburse = ReimbursementRequest::with(['category', 'approval_reimbursement'])
            ->withMax('approval_reimbursement as reject_reason', 'rejection_reason')
            ->withMax('approval_reimbursement as last_status', 'status')
            ->paginate(10);
        return $this->paginateResponse($reimburse, 'Data Reimburse ditemukan');
    }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => 'required',
            'employees_id' => 'numeric',
            'description' => 'nullable',
            'expense_date' => 'required|date',
            'amount' => 'required|numeric',
            'attachment' => 'required|file|max:2048', // Max 2MB
        ]);

        $data['employees_id'] = FacadesAuth::user()->id_employees;
        if ($data['expense_date']) {
            $expenseDate = Carbon::parse($data['expense_date']);
            $now = Carbon::now();

            // Cek apakah tanggal sudah lebih dari 1 bulan yang lalu
            if ($expenseDate->diffInMonths($now) >= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: Reimburse tidak valid!'
                ], 422);
            }
        }
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('reimbursement_request', 'public');
            $data['attachment_url'] = Storage::disk('public')->url($path);
        }
        $result = DB::transaction(function () use ($data) {
            $reimbursement = ReimbursementRequest::create($data);

            // Gunakan relasi agar lebih 'Eloquent'
            $approvalReimbursement = $reimbursement->approval_reimbursement()->create([
                'status' => 'PENDING',
                'date_submitted' => now(),
                'total_amount' => $data['amount'],
                'date_approved' => null,
            ]);
            Utils::logApproval(
                $approvalReimbursement,
                $approvalReimbursement->id_approval,
                Action::SUBMIT
            );
            return $reimbursement;
        });
        $finalData = ReimbursementRequest::withMax('approval_reimbursement as last_status', 'status')
            ->find($result->id_request); // Sesuaikan primary key Anda

        return response()->json([
            'message' => 'Berhasil melakukan submit data !',
            'data' => $finalData
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $reimburse = ReimbursementRequest::find($id);
        if (!$reimburse) {
            return response()->json([
                'success' => false,
                'message' => 'Data Reimburse tidak ditemukan'
            ], 404); // Mengembalikan status 404 Not Found
        }

        return response()->json(['data' => $reimburse]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $reimburse = ReimbursementRequest::find($id);

        // 1. Cek apakah data ada
        if (!$reimburse) {
            return response()->json([
                'success' => false,
                'message' => 'Data Reimburse tidak ditemukan'
            ], 404);
        }
        $data = $request->validate([
            'category_id' => 'required',
            'employees_id' => 'required|numeric',
            'description' => 'nullable',
            'expense_date' => 'required|date',
            'amount' => 'required|numeric',
            'attachment' => 'nullable|file|max:2048', // Ubah jadi nullable
        ]);

        // 2. Proses File Upload
        if ($request->hasFile('attachment')) {

            // (Opsional - Praktik Terbaik) Hapus file gambar lama dari server agar storage tidak penuh
            if ($reimburse->attachment_url) {
                Storage::disk('public')->delete($reimburse->attachment_url);
            }
            $path = $request->file('attachment')->store('reimbursement_request', 'public');
            // Simpan file baru
            $data['attachment_url'] = Storage::disk('public')->url($path);
        }

        // 3. PENTING: Hapus key 'attachment' dari $data. 
        // Kenapa? Karena 'attachment' berisi file (objek), jika dipaksa masuk DB akan error. 
        // Kita hanya butuh menyimpan 'attachment_url' saja ke DB.
        if (isset($data['attachment'])) {
            unset($data['attachment']);
        }

        // 4. Update data menggunakan variabel $data yang sudah divalidasi dan bersih!
        // JANGAN gunakan $request->all() lagi di sini.
        $isUpdated = $reimburse->update($data);
        // 3. Cek apakah proses update ke database GAGAL
        if (!$isUpdated) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan update data!'
            ], 500);
        }
        return response()->json([
            'success' => true,
            'message' => 'Berhasil melakukan update data !',
            'data' => $reimburse
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        ReimbursementRequest::destroy($id);
        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        ], 200);
    }

    public function myReimburse(): JsonResponse
    {
        // 1. Ambil ID dari user yang sedang login via Sanctum
        $authId = FacadesAuth::user()->id_employees;
        // 2. Query berdasarkan auth ID tersebut
        $reimbursements = ReimbursementRequest::with(['category']) // Load relasi category
            ->withMax('approval_reimbursement as reject_reason', 'rejection_reason')
            ->withMax('approval_reimbursement as last_status', 'status')
            ->where('employees_id', $authId)
            ->paginate(request('per_page', 10));
        $reimbursements->setCollection(
            ReimbursementResource::collection($reimbursements->getCollection())->collection
        );
        // 3. Return menggunakan Trait paginateResponse yang sudah kita buat
        return $this->paginateResponse(
            $reimbursements,
            'Data Reimburse Anda ditemukan'
        );
    }
}

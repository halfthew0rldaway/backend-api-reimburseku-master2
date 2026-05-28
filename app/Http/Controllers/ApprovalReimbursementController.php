<?php

namespace App\Http\Controllers;

use App\Enums\Action;
use App\Models\ApprovalReimbursement;
use App\Models\LogApproval;
use App\Traits\ApiResponsePaginate;
use App\Utility\Utils;
use Carbon\Traits\Timestamp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use function PHPUnit\Framework\isNull;

class ApprovalReimbursementController extends Controller
{
    use ApiResponsePaginate;
    public function index(): JsonResponse
    {
        $category = ApprovalReimbursement::paginate(10);

        return $this->paginateResponse($category, 'Data Approval Reimbursement berhasil ditemukan');
    }

    public function logApprovalReimbursement(int $id_approval): JsonResponse
    {
        $logApproval = LogApproval::where('approval_id', $id_approval)->get();

        Utils::notFoundObject($logApproval->isNotEmpty(), 'Data Log Approval tidak di temukan!');

        return response()->json([
            'success' => true,
            'message' => 'Data Log Approval berhasil ditemukan',
            'data' => $logApproval
        ]);
    }
    public function actionApproveOrReject(Request $request, int $id): JsonResponse
    {
        $approvalReimbursement = ApprovalReimbursement::find($id);

        if (!$approvalReimbursement) {
            return response()->json([
                'success' => false,
                'message' => 'Data Approval Reimbursement tidak ditemukan!'
            ], 404);
        }

        $data = $request->validate([
            'status' => 'required|string|in:APPROVED,REJECTED',
            'date_approved' => 'nullable|date',
            'total_amount' => 'nullable|numeric',
            'transfer_receipt' => 'nullable|file|max:2048',
            'rejection_reason' => 'nullable|string',
        ]);

        if ($data['status'] === Action::APPROVED->value) {
            $data['date_approved'] = date('Y-m-d H:i:s');
            $data['rejection_reason'] = null;
            $transferReceiptPath = null;
            if ($request->hasFile('transfer_receipt')) {
                $path = $request->file('transfer_receipt')->store('transfer_receipts', 'public');
                // Gunakan Storage::url() agar lebih fleksibel dibanding manual path
                $transferReceiptPath = Storage::disk('public')->url($path);
                $data['transfer_receipt'] = $transferReceiptPath;
            }

            $status = ($transferReceiptPath !== null)
                ? Action::PAID
                : Action::APPROVED;
            $data['status'] = $status;

            Utils::logApproval(
                $approvalReimbursement,
                $approvalReimbursement->id_approval,
                $status
            );
        } else if ($data['status'] === Action::REJECTED->value) {
            $data['date_approved'] = null;
            $data['total_amount'] = null;
            Utils::logApproval(
                $approvalReimbursement,
                $approvalReimbursement->id_approval,
                Action::REJECTED
            );
        }

        $isUpdated = $approvalReimbursement->update($data);

        if ($isUpdated) {

            return response()->json([
                'success' => true,
                'message' => 'Data Approval Reimbursement berhasil diperbarui',
                'data' => $approvalReimbursement
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui Data Approval Reimbursement'
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        $approvalReimbursement = ApprovalReimbursement::find($id);

        if (!$approvalReimbursement) {
            return response()->json([
                'success' => false,
                'message' => 'Data Approval Reimbursement tidak ditemukan!'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Approval Reimbursement berhasil ditemukan',
            'data' => $approvalReimbursement
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $approvalReimbursement = ApprovalReimbursement::find($id);

        if (!$approvalReimbursement) {
            return response()->json([
                'success' => false,
                'message' => 'Data Approval Reimbursement tidak ditemukan!'
            ], 404);
        }

        $isDeleted = $approvalReimbursement->destroy();

        if ($isDeleted) {

            return response()->json([
                'success' => true,
                'message' => 'Data Approval Reimbursement berhasil dihapus'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus Data Approval Reimbursement'
            ], 500);
        }
    }
}

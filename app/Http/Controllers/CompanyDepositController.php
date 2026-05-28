<?php

namespace App\Http\Controllers;

use App\Enums\Action;
use App\Interfaces\ApiInterface;
use App\Models\ApprovalReimbursement;
use App\Models\CompanyDeposit;
use App\Models\LogCompanyDeposit;
use App\Traits\ApiResponsePaginate;
use App\Utility\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CompanyDepositController extends Controller implements ApiInterface
{
    use ApiResponsePaginate;

    public function index(): JsonResponse
    {
        $role = CompanyDeposit::paginate(10);

        return $this->paginateResponse($role, 'Data Company Deposit berhasil ditemukan');
    }
    public function logCompanyDeposit(int $id_deposit): JsonResponse
    {
        $logDeposit = LogCompanyDeposit::where('deposit_id', $id_deposit)->get();

        Utils::notFoundObject($logDeposit->isNotEmpty(), 'Data Log Company Deposit tidak di temukan!');

        return response()->json([
            'success' => true,
            'message' => 'Data Log Company Deposit berhasil ditemukan',
            'data' => $logDeposit
        ]);
    }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'bank_ref_number' => 'required|string',
            'amount' => 'required|numeric',
            'transaction_date' => 'required|string',
            'source_fund_id' => 'required|integer',
            'notes' => 'nullable|string',
            'transfer_receipt' => 'nullable|file|max:2048',
        ]);
        if ($request->hasFile('transfer_receipt')) {
            $path = $request->file('transfer_receipt')->store('transfer_receipts', 'public');
            $data['transfer_receipt'] = Storage::disk('public')->url($path);
        }
        // Jalankan transaksi dari AWAL
        $companyDeposit = DB::transaction(function () use ($data) {
            // 1. Simpan Deposit
            $deposit = CompanyDeposit::create($data);

            // 2. Ambil data user yang sedang login
            $user = Auth::user();

            // 3. Simpan Log
            LogCompanyDeposit::create([
                'deposit_id' => $deposit->id_deposit,
                'action' => Action::SUBMIT, // Jika dicasting ke Enum di Model, tidak perlu ->value
                'comments' => sprintf(
                    "Deposit ID#%s dibuat oleh %s pada %s",
                    $deposit->id_deposit,
                    $user->name,
                    Utils::convertDateFormat($deposit->created_at)
                ),
            ]);

            return $deposit;
        });
        return response()->json([
            'success' => true,

            'message' => 'Berhasil melakukan submit data !',
            'data' => $companyDeposit
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $companyDeposit = CompanyDeposit::find($id);
        Utils::notFoundObject($companyDeposit !== null, 'Data Company Deposit tidak di temukan!');


        return response()->json([
            'status' => true,
            'message' => 'Data Company Deposit ditemukan',
            'data' => $companyDeposit
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $companyDeposit = CompanyDeposit::find($id);

        Utils::notFoundObject($companyDeposit !== null, 'Data Company Deposit tidak di temukan!');
        $data = $request->validate([
            'bank_ref_number' => 'nullable|string',
            'amount' => 'nullable|string',
            'transaction_date' => 'nullable|string',
            'source_fund_id' => 'nullable|integer',
            'notes' => 'nullable|string',
            'transfer_receipt' => 'nullable|file|max:2048',

        ]);
        if ($request->hasFile('transfer_receipt')) {
            $path = $request->file('transfer_receipt')->store('transfer_receipts', 'public');
            $data['transfer_receipt'] = Storage::disk('public')->url($path);

        } else {
            // Jika tidak ada file baru yang diupload, pastikan untuk mempertahankan nilai lama
            $data['transfer_receipt'] = $companyDeposit->transfer_receipt;
        }


        $isUpdated = DB::transaction(function () use ($companyDeposit, $data) {

            $companyDeposit->fill($data);
            Utils::logDeposit(
                $companyDeposit,
                $companyDeposit->id_deposit,
                Action::UPDATE
            );

            return $companyDeposit->update();
            ;
        });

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
            'data' => $companyDeposit
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $companyDeposit = CompanyDeposit::find($id);
        Utils::logDeposit(
            $companyDeposit,
            $companyDeposit->id_deposit,
            Action::DELETE
        );
        $companyDeposit->delete();
        Utils::notFoundObject($companyDeposit !== null, 'Data Company Deposit tidak di temukan!');

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ], 200);
    }

    public function draftDeposit()
    {
        return response()->json([
            'success' => true,

            'message' => 'Berhasil menemukan data Draft Deposit!',
            'data' => CompanyDeposit::onlyTrashed()->get()
        ]);
    }

    public function recoveryDepositById(int $id_deposit)
    {

        $companyDeposit = CompanyDeposit::onlyTrashed()->find($id_deposit);
        Utils::logDeposit(
            $companyDeposit,
            $companyDeposit->id_deposit,
            Action::RECOVERY
        );
        $companyDeposit->restore();

        return response()->json([
            'status' => true,
            'message' => 'Recovery successfully'
        ], 200);
    }

    public function getBalanceStats(): JsonResponse
    {
        // 1. Menunggu (Pending)
        $menunggu = ApprovalReimbursement::whereRaw("LOWER(status) = ?", ['pending'])
            ->sum('total_amount');

        // 2. Telah Dibayarkan (Approved & Paid)
        $telahDibayarkan = ApprovalReimbursement::whereIn('status', ['APPROVED', 'PAID', 'approved', 'paid'])
            ->sum('total_amount');

        // 3. Saldo Kas (Total Deposit - Telah Dibayarkan)
        $totalDeposit = CompanyDeposit::sum('amount');
        $saldoKas = $totalDeposit - $telahDibayarkan;

        // Return data dalam bentuk JSON atau passing ke view
        return response()->json([
            'status' => true,
            'message' => 'Berhasil mendapatkan data statistik saldo kas!',
            'data' => [
                'saldo_kas' => (float)$saldoKas,
                'telah_dibayarkan' => (float)$telahDibayarkan,
                'menunggu' => (float)$menunggu,
            ]
        ]);

        // Jika menggunakan Blade view:
        // return view('dashboard.index', compact('saldoKas', 'telahDibayarkan', 'menunggu'));
    }
}

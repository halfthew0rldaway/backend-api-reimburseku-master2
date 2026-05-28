<?php

namespace App\Http\Controllers;

use App\Interfaces\ApiInterface;
use App\Models\AccountPayout;
use App\Models\Employee;
use App\Traits\ApiResponsePaginate;
use App\Utility\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller implements ApiInterface
{
    use ApiResponsePaginate;
    public function index(): JsonResponse
    {
        $employees = Employee::withCount('reimbursement_requests')
            ->withSum('reimbursement_requests', 'amount')
            ->paginate(10);

        return $this->paginateResponse($employees, 'Data Employee berhasil ditemukan');
    }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'role_id' => 'required|integer|exists:role,id_role',

            'account_payout_id' => 'required|integer|exists:account_payout,id_account_payout',

            'name' => 'required|string',

            'email' => 'required|email|unique:employees,email',

            'password' => 'required|string|min:8',

            // Ubah jadi string agar angka 0 di depan atau +62 tidak error
            'phone' => 'required|string|max:15',

            'address' => 'nullable|string',
            'position' => 'required|string|max:100',
        ]);
        $data['password'] = bcrypt($data['password']);


        return response()->json([
            'message' => 'Berhasil melakukan submit data !',
            'data' => Employee::create($data)
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $employee = Employee::find($id);
        Utils::notFoundObject($employee !== null, 'Data Employee tidak di temukan!');


        return response()->json([
            'status' => true,
            'message' => 'Data employee ditemukan',
            'data' => $employee
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return $this->updateGeneral($request, $id);
    }
    public function updateProfile(Request $request): JsonResponse
    {
        $authId = Auth::user()->id_employees;
        return $this->updateGeneral($request, $authId);
    }
    public function updateGeneral(Request $request, int $id): JsonResponse
    {
        $employee = Employee::find($id);

        Utils::notFoundObject($employee !== null, 'Data Employee tidak di temukan!');

        $data = $request->validate([
            'role_id'             => 'nullable|integer',
            'account_number'      => 'required|string',
            'account_holder_name' => 'required|string',
            'provider_id' => 'required|integer',
            'name'                => 'required|string',
            'email'               => 'required|email',
            'password'            => 'nullable|string|min:8',

            'phone'               => 'required|string|max:15',
            'address'             => 'nullable|string',
            'position'            => 'required|string|max:100',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        DB::transaction(function () use ($employee, $data) {
            // 1. Ekstrak data employee (buang data rekening dari array)
            $employeeData = collect($data)->except(['account_holder_name', 'account_number'])->toArray();

            // 2. Logika Account Payout (Karena Employee punya account_payout_id)
            if (!empty($data['account_number'])) {

                if ($employee->account_payout_id) {
                    // Skenario A: Employee SUDAH PUNYA rekening -> Update rekening lamanya
                    AccountPayout::where('id_account_payout', $employee->account_payout_id)->update([
                        'account_holder_name' => $data['account_holder_name'],
                        'provider_id' => $data['provider_id'],
                        'account_number'      => $data['account_number']
                    ]);
                } else {
                    // Skenario B: Employee BELUM PUNYA rekening -> Buat baru & sambungkan ID-nya
                    $newAccount = AccountPayout::create([
                        'account_holder_name' => $data['account_holder_name'],
                        'provider_id' => $data['provider_id'],
                        'account_number'      => $data['account_number']
                    ]);

                    // Masukkan ID rekening baru ini ke data employee yang akan diupdate
                    $employeeData['account_payout_id'] = $newAccount->id;
                }
            }

            // 3. Update table Employee
            $employee->update($employeeData);
        });

        return response()->json([
            'success' => true,
            'message' => 'Berhasil melakukan update data!',
            // Opsional: .fresh() untuk memastikan data yang di-return adalah yang paling baru
            'data'    => $employee->fresh()
        ]);
    }
    public function destroy(int $id): JsonResponse
    {
        $employee = Employee::destroy($id);
        Utils::notFoundObject($employee !== null, 'Data Employee tidak di temukan!');

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ], 200);
    }
}

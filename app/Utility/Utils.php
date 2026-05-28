<?php

namespace App\Utility;

use App\Enums\Action;
use App\Models\Employee;
use App\Models\LogApproval;
use App\Models\LogCompanyDeposit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class Utils
{
    static function notFoundObject(bool $isFound, string $message)
    {
        if (!$isFound) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => $message,
                'data' => new \stdClass()

            ], 404));
        }
    }

    static function convertDateFormat(?string $date): string
    {
        if (!$date) return '-';

        return Carbon::parse($date)
            ->locale('id')
            ->settings(['formatFunction' => 'translatedFormat'])
            ->isoFormat('D MMMM YYYY');
    }
    /**
     * Fungsi Helper Internal untuk mendeteksi perubahan kolom.
     */
    private static function getModelChanges(Model $model): array
    {
        $changes = [];
        foreach ($model->getDirty() as $column => $newValue) {
            $oldValue = $model->getOriginal($column);
            $columnName = str_replace('_', ' ', $column);
            $changes[] = "[$columnName] dari '$oldValue' menjadi '$newValue'";
        }
        return $changes;
    }

    /**
     * Log khusus untuk Company Deposit
     */
    public static function logDeposit(Model $model, int $depositId, Action $action): void
    {
        $changes = self::getModelChanges($model);
        if (empty($changes) && $action === Action::UPDATE) return;

        $user = Auth::user();
        
        LogCompanyDeposit::create([
            'deposit_id' => $depositId,
            'action'     => $action->value,
            'comments'   => sprintf(
                "Deposit ID#%s %s oleh %s. %s pada %s",
                $depositId,
                strtolower($action->name),
                $user->name ?? 'System',
                !empty($changes) ? "Perubahan: " . implode(', ', $changes) : "",
                Utils::convertDateFormat(now())
            ),
        ]);
    }

    /**
     * Log khusus untuk Approval
     */
    public static function logApproval(Model $model, int $approvalId, Action $action): void
    {
        $changes = self::getModelChanges($model);
        $user = Auth::user();

        LogApproval::create([
            'approval_id'  => $approvalId,
            'employees_id' => $user->id_employees ?? null,
            'action'       => $action->value,
            'comments'     => sprintf(
                "Approval ID#%s %s oleh %s pada %s. %s",
                $approvalId,
                strtolower($action->name),
                $user->name ?? 'System',
                Utils::convertDateFormat(now()),
                !empty($changes) ? "Catatan perubahan: " . implode(', ', $changes) : ""
            ),
        ]);
    }
}

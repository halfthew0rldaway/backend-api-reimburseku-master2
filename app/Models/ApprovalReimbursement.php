<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApprovalReimbursement extends Model
{
    protected $table = 'approval_reimbursement';
    protected $primaryKey = 'id_approval';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'status',
        'date_approved',
        'rejection_reason',
        'request_id',
        'total_amount',
        'transfer_receipt',
        'date_submitted'
    ];

    protected $casts = [
        'total_amount' => 'float',
    ];
    public function reimbursement_request(): BelongsTo
    {
        return $this->belongsTo(ReimbursementRequest::class, 'request_id', 'id_request');
    }
    public function log_approval(): HasMany
    {
        return $this->hasMany(LogApproval::class, 'approval_id', 'id_approval');
    }


}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LogApproval extends Model
{
    protected $table = 'log_approval';
    protected $primaryKey = 'id_log';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'approval_id',
        'employees_id',
        'action',
        'comments'
    ];
    public function employees(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employees_id', 'id_employees');
    }
    public function approvals(): HasMany
    {
        return $this->hasMany(ApprovalReimbursement::class, 'approval_id', 'id_approval');
    }
}

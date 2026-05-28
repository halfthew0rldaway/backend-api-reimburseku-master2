<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Authenticatable
{
    use HasApiTokens;
    protected $table = 'employees';
    protected $primaryKey = 'id_employees';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;

    public function account_payout(): BelongsTo
    {
        return $this->belongsTo(AccountPayout::class, 'account_payout_id', 'id_account_payout');
    }
    protected $casts = [
        'role_id' => \App\Enums\UserRole::class,
    ];
    protected $fillable = [
        'role_id',
        'account_payout_id',
        'name',       // Pastikan 'name' ada di sini!
        'email',
        'password',
        'phone',
        'address',
        'position'
    ];    // public function provider(): HasOneThrough
    // {
    //     return $this->hasOneThrough(
    //         Provider::class,
    //         AccountPayout::class,
    //         'employees_id',
    //         'account_payout_id',
    //         'id_employees',
    //         'id_account_payout'
    //     );
    // }
    public function log_approval(): HasMany
    {
        return $this->hasMany(LogApproval::class, 'employees_id', 'id_employees');
    }
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Roles::class, 'roles_employees', 'employees_id', 'role_id', 'id_employees', 'id_role');
    }

    public function reimbursement_message_receiver(): HasMany
    {
        return $this->hasMany(ReimbursementMessage::class, 'receiver_id', 'id_employees');
    }
    public function reimbursement_message_sender(): HasMany
    {
        return $this->hasMany(ReimbursementMessage::class, 'sender_id', 'id_employees');
    }

    public function reimbursement_requests(): HasMany
    {
        return $this->hasMany(ReimbursementRequest::class, 'employees_id', 'id_employees');
    }
}

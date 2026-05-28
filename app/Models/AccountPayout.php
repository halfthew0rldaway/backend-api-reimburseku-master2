<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AccountPayout extends Model
{
    protected $table = 'account_payout';
    protected $primaryKey = 'id_account_payout';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;

    public function providers(): BelongsTo
    {
        return $this->belongsTo(Provider::class, 'provider_id', 'id_provider');
    }
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'employees_id', 'id_employees');
    }
}

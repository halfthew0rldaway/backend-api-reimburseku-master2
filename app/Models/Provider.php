<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    protected $table = 'provider';
    protected $primaryKey = 'id_provider';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'provider_name',
        'provider_type',
        'code_provider',
        'is_active',
    ];
    public function account_payouts(): HasMany
    {
        return $this->hasMany(AccountPayout::class, 'provider_id', 'id_provider');
    }
}

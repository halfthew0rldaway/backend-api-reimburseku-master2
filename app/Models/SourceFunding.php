<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SourceFunding extends Model
{
    protected $table = 'source_funding';
    protected $primaryKey = 'id_source_fund';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'source_bank_name',
        'source_account_number',
        'allocation_purpose',
    ];
    public function company_deposits(): HasMany
    {
        return $this->hasMany(CompanyDeposit::class, 'source_fund_id', 'id_source_fund');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogCompanyDeposit extends Model
{
    //
    protected $table = 'log_company_deposit';
    protected $primaryKey = 'id_log_company_deposit';
    protected $keyType = 'integer';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'deposit_id',
        'action',
        'comments',
    ];

    public function companyDeposit()
    {
        return $this->belongsTo(CompanyDeposit::class, 'deposit_id', 'id_deposit');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReimbursementRequest extends Model
{
    protected $table = 'reimbursement_request';
    protected $primaryKey = 'id_request';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = ['id_request'];
    protected $casts = [
        'amount' => 'float',
    ];
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id_category');
    }

    public function approval_reimbursement(): HasMany
    {
        return $this->hasMany(ApprovalReimbursement::class, 'request_id', 'id_request');
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'category';
    protected $primaryKey = 'id_category';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'category_name',
        'description',

    ];
    public function reimbursement_request(): HasMany
    {
        return $this->hasMany(ReimbursementRequest::class, 'category_id', 'id_category');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Roles extends Model
{
    protected $table = 'role';
    protected $primaryKey = 'id_role';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'role_name',
        'description',
        'slug',
    ];
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'role_id', 'id_role');
    }
}

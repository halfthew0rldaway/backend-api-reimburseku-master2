<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class EmployeeRole extends Pivot
{
    protected $table = 'roles_employees';
    protected $foreignKey = "employees_id";
    protected $relatedKey = "role_id";
    public $timestamps = false;

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employees_id', 'id_employees');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Roles::class, 'role_id', 'id_role');
    }
}

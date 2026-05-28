<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReimbursementMessage extends Model
{
    protected $table = 'reimbursement_message';
    protected $primaryKey = 'id_message';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'receiver_id',
        'sender_id',
        'message_content'
    ];
    public function reimbursement_message_receiver(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'receiver_id', 'id_employees');
    }
    public function reimbursement_message_sender(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'sender_id', 'id_employees');
    }
}

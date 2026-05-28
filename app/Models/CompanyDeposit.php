<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Prunable; // Import trait
use Illuminate\Database\Eloquent\Builder;
class CompanyDeposit extends Model
{
    use SoftDeletes;
    protected $table = 'company_deposit';
    protected $primaryKey = 'id_deposit';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'bank_ref_number',
        'source_fund_id',
        'amount',
        'transaction_date',
        'transfer_receipt',
        'notes',
    ];
    
    protected $casts = [
        'source_fund_id' => 'integer',
        'amount' => 'float',
    ];
    public function source_fund(): BelongsTo
    {
        return $this->belongsTo(SourceFunding::class, 'source_fund_id', 'id_source_fund');
    }


    /**
     * Tentukan query untuk data soft-delete yang akan dihapus permanen otomatis.
     */
    public function prunable(): Builder
    {
        // Mengambil data yang sudah di-soft delete (deleted_at tidak null)
        // dan berumur lebih dari 30 hari sejak PERTAMA KALI DIBUAT (created_at)
        return static::onlyTrashed()
                     ->where('deleted_at', '<=', now()->subDays(30));
    }

    /**
     * Eksekusi penghapusan permanen (Force Delete)
     */
    protected function pruning(): void
    {
        // Menghapus permanen dari database
        $this->forceDelete();
        
        // Opsional: Hapus file fisik dari storage jika ada
        if ($this->transfer_receipt) {
            // Karena database Anda hanya menyimpan nama file (setelah perbaikan sebelumnya),
            // kita hapus file tersebut dari folder public
            \Illuminate\Support\Facades\Storage::disk('public')->delete($this->transfer_receipt);
        }
    }
}

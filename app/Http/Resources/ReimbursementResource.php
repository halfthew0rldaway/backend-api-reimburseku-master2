<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReimbursementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_request'     => $this->id_request,
            'category_name'  => $this->category->category_name, // Mengambil nama dari relasi
            'description'    => $this->description,
            'expense_date'   => $this->expense_date,
            'attachment_url' => $this->attachment_url,
            'amount'         => $this->amount,
            'rejection_reason' => $this->reject_reason ?? null, // Ambil alasan penolakan jika ada
            'last_status'    => $this->last_status ?? null, // Pastikan relasi/data ini tersedia
        ];
    }
}

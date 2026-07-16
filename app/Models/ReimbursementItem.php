<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class ReimbursementItem extends Model
{
    use HasUuid;

    protected $fillable = [
        'reimbursement_id', 'description', 'amount', 'receipt_path', 'date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
        ];
    }

    public function reimbursement()
    {
        return $this->belongsTo(Reimbursement::class);
    }
}

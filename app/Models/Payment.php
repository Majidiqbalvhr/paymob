<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'receive_amount',
        'remaining_amount',
        'change',
        'status'
    ];
    public function purchaseBalance()
    {
        return $this->belongsTo(PurchaseBalance::class, 'purchase_id');
    }
}

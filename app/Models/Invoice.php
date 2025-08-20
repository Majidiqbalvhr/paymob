<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = [
        'transaction_id',
        'agent_name',
        'network_name',
        'agent_email',
        'country_name',
        'product_sku',
        'product_name',
        'product_category',
        'phone_number',
        'transfer_amount',
        'transfer_fee',
        'receiving_currency_ios',
        'sending_currency_ios',
        'receive_value',
    ];
    public function transactions()
    {
        return $this->belongsTo(Transaction::class);
    }
}

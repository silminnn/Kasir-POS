<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'product_id',
        'product_name',
        'cost_price',
        'selling_price',
        'quantity',
        'subtotal',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getFormattedQuantityAttribute()
    {
        $qty = (float) $this->quantity;
        return (floor($qty) == $qty) ? (int)$qty : rtrim(rtrim(number_format($qty, 3, '.', ''), '0'), '.');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'quantity',
        'notes',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedQuantityAttribute()
    {
        $qty = (float) abs($this->quantity);
        $formatted = (floor($qty) == $qty) ? (int)$qty : rtrim(rtrim(number_format($qty, 3, '.', ''), '0'), '.');
        return ($this->quantity < 0 ? '-' : '+') . $formatted;
    }
}

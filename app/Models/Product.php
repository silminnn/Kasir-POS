<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'category',
        'cost_price',
        'selling_price',
        'stock',
        'unit',
        'status',
        'image',
    ];

    public function categoryObj()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(storage_path('app/public/' . $this->image))) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    public function getIsWeightedAttribute()
    {
        $unit = strtolower(trim($this->unit ?? ''));
        return in_array($unit, ['kg', 'gram', 'gr', 'g', 'ons', 'liter', 'lt', 'l', 'ml'])
            || str_contains($unit, 'kg')
            || str_contains($unit, 'gram')
            || str_contains($unit, 'timbang');
    }

    public function getFormattedStockAttribute()
    {
        $stock = (float) $this->stock;
        return (floor($stock) == $stock) ? (int)$stock : rtrim(rtrim(number_format($stock, 3, '.', ''), '0'), '.');
    }
}

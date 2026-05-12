<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('products', key: 'id_product')]
#[Fillable(['category_id', 'name', 'description', 'stock', 'min_stock', 'sell_price', 'purchase_price', 'unit', 'storage', 'photo'])]

class Product extends Model
{
    use HasFactory;

    protected $casts = [
        'stock' => 'integer',
        'min_stock' => 'integer',
        'sell_price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id_category');
    }
}

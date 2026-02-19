<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NutritionLabel extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'calories',
        'protein',
        'carbohydrates',
        'fat',
        'fiber',
        'sugar',
        'sodium',
        'cholesterol',
        'vitamins',
        'minerals',
        'allergens',
        'dietary_info',
    ];

    protected function casts(): array
    {
        return [
            'calories' => 'integer',
            'protein' => 'decimal:2',
            'carbohydrates' => 'decimal:2',
            'fat' => 'decimal:2',
            'fiber' => 'decimal:2',
            'sugar' => 'decimal:2',
            'sodium' => 'decimal:2',
            'cholesterol' => 'decimal:2',
        ];
    }

    /**
     * Relationships
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

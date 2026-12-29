<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Meal extends Model
{
    use HasFactory;

    /**
     * الحقول المسموح بتعبئتها (mass assignment).
     */
    protected $fillable = [
        'category_id',
        'name',
        'price',
    ];

    /**
     * تحويل السعر لرقم عشري.
     */
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * العلاقة: الوجبة بتنتمي لكاتيجوري واحد.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

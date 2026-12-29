<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * الحقول المسموح بتعبئتها (mass assignment).
     */
    protected $fillable = [
        'name',
    ];

    /**
     * العلاقة: الكاتيجوري الواحد عنده وجبات كتير.
     */
    public function meals(): HasMany
    {
        return $this->hasMany(Meal::class);
    }
}

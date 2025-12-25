<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'short_description',
        'specifics',
        'image1',
        'image2',
        'image3',
        'image4',
        'image5',
        'price',
        'discount',
        'sku',
        'new',
        'tags'
    ];

    protected $appends = ['is_favorite'];

    public function getIsFavoriteAttribute()
    {
        if (!auth()->check()) {
            return false;
        }

        return auth()->user()
            ->favorites()
            ->where('product_id', $this->id)
            ->exists();
    }

    public function category() : BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function favorites() : BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }
}

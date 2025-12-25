<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    const STATUS_NEW = 0;
    const STATUS_PAID = 1;

    protected $table = 'orders';
    public $timestamps = true;
    protected $fillable = ['user_id', 'name', 'email', 'total', 'status'];

    protected $casts = [
        'status' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(OrderProduct::class);
    }

    public function orderProducts(): hasMany
    {
        return $this->hasMany(OrderProduct::class);
    }

    protected static function booted()
    {
        static::deleting(function ($order) {
            if ($order->isForceDeleting()) {
                // жёсткое удаление
                $order->products()->forceDelete();
            } else {
                // soft delete
                $order->products()->delete();
            }
        });

        static::restoring(function ($order) {
            $order->products()->withTrashed()->restore();
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'orders-_items';
    protected $guarded = [];
    /**
     * @return BelongsTo<Order,OrderItem>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Book,OrderItem>
     */
    public function books(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}

<?php

namespace Modules\Orders\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Orders\Database\factories\OrderRateFactory;

class OrderRate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'products',
        'services',
        'worker',
        'comment'
    ];
}

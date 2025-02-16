<?php

namespace Modules\Orders\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounts\App\Models\Vendor;
use Modules\Accounts\App\Models\Worker;
use Modules\Orders\Database\factories\OrderWinchFactory;

class OrderWinch extends Model
{
    use SoftDeletes;

    protected $fillable = ['order_id', 'distance_in_meters', 'duration_in_minutes', 'from_lat', 'from_lon', 'from_text', 'to_lat', 'to_lon', 'to_text', 'vendor_id', 'worker_id'];

    public function worker(): BelongsTo
    {
        return $this->belongsTo(Worker::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}

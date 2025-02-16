<?php

namespace Modules\Orders\App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounts\App\Models\Vendor;
use Modules\Accounts\App\Models\Worker;
use Modules\Orders\Database\factories\OrderVendorFactory;

class OrderVendor extends Model
{
    use SoftDeletes;

    protected $fillable = ['order_id', 'vendor_id', 'worker_id', 'products_price', 'services_price', 'tax_price', 'delivery_price', 'total', 'status'];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getDeliveryTimeAttribute($val)
    {
        return $val ? Carbon::createFromFormat('Y-m-d H:i:s', $val) : null;
    }

    public function worker(): BelongsTo
    {
        return $this->belongsTo(Worker::class);
    }
}

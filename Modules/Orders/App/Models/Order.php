<?php

namespace Modules\Orders\App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounts\App\Models\Address;
use Modules\Accounts\App\Models\User;
use Modules\Accounts\App\Models\UserCar;
use Modules\Accounts\App\Models\Vendor;
use Modules\Accounts\App\Models\Worker;
use Modules\Cars\App\Models\Car;
use Modules\Products\App\Models\Product;
use Modules\Products\App\Models\Service;
use Kirschbaum\PowerJoins\PowerJoins;

/**
 * @property string $id
 * @property \App\Models\User $user_id
 * @property \App\Models\User $user_car_id
 * @property \Modules\Orders\App\Models\Car $car_id
 * @property \Modules\Orders\App\Models\Address $address_id
 * @property string $status
 * @property string $has_service
 * @property string $payment_method
 * @property string $type
 * @property string $delivery_time
 * @property string $products_price
 * @property string $services_price
 * @property string $tax_price
 * @property string $delivery_price
 * @property string $total
 * @property string $payment_code
 */
class Order extends Model
{
    use SoftDeletes, PowerJoins;
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'user_id',
        'user_car_id',
        'car_id',
        'address_id',
        'status',
        'has_service',
        'payment_method',
        'type',
        'delivery_time',
        'products_price',
        'services_price',
        'tax_price',
        'delivery_price',
        'total',
        'payment_code'
    ];

    protected $casts = [
        'has_service' => 'boolean',
        'delivery_time' => 'datetime',
        'created_at' => 'datetime',
    ];


    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => date('d-m-Y H:i A', strtotime($value)),
        );
    }

    protected function deliveryTime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => date('d-m-Y H:i A', strtotime($value)),
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }


    public function userCar(): BelongsTo
    {
        return $this->belongsTo(UserCar::class, 'user_car_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')
            ->withTimestamps()
            ->withPivot(['unit_price', 'qty', 'total', 'vendor_id', 'product_id']);
    }

    public function vendors(): BelongsToMany
    {
        return $this->belongsToMany(Vendor::class, 'order_vendors')->withPivot(['id', 'status', 'has_service', 'delivery_time', 'products_price', 'services_price', 'tax_price', 'delivery_price', 'total', 'worker_id']);
    }

    public function getDeliveryTimeAttribute($val)
    {
        return $val ? Carbon::createFromFormat('Y-m-d H:i:s', $val) : null;
    }

    public function rate()
    {
        return $this->hasOne(OrderRate::class);
    }

    public function vendorOrders()
    {
        return $this->hasMany(OrderVendor::class);
    }

    public function winchOrder()
    {
        return $this->hasMany(OrderWinch::class);
    }

    public function emergencyOrder()
    {
        return $this->hasOne(OrderEmergency::class);
    }

    public function workers(): BelongsToMany
    {
        return $this->belongsToMany(Worker::class, 'order_vendors')->withTimestamps()->withPivot(['id', 'status', 'has_service', 'delivery_time', 'products_price', 'services_price', 'tax_price', 'delivery_price', 'total', 'worker_id']);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'order_service')->withPivot(['price']);
    }
}

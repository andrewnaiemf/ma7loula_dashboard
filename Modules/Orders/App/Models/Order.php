<?php

namespace Modules\Orders\App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Accounts\App\Models\User;
use Modules\Cars\App\Models\Car;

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
        'has_service' => 'boolean'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userCar()
    {
        return $this->belongsTo(User::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

//    public function address()
//    {
//        return $this->belongsTo(\Modules\Orders\App\Models\Address);
//    }
}

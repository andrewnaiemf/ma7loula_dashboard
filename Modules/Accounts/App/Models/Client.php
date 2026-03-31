<?php

namespace Modules\Accounts\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kirschbaum\PowerJoins\PowerJoins;
use Modules\Cars\App\Models\Car;

/**
 * @property string $id
 * @property \App\Models\User $user_id
 * @property \Modules\Accounts\App\Models\Address $default_address_id
 * @property \Modules\Accounts\App\Models\Car $default_car_id
 */
class Client extends Model
{
    use SoftDeletes, PowerJoins;
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'user_id',
        'default_address_id',
        'default_car_id'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function defaultAddress()
    {
        return $this->belongsTo(Address::class);
    }

    public function defaultCar()
    {
        return $this->belongsTo(Car::class);
    }
}

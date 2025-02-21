<?php

namespace Modules\Accounts\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Locations\App\Models\City;
use Modules\Locations\App\Models\State;

/**
 * @property string $id
 * @property string $name
 * @property string $lat
 * @property string $lon
 * @property string $details
 * @property \App\Models\User $user_id
 * @property \Modules\Accounts\App\Models\Client $client_id
 * @property \Modules\Accounts\App\Models\State $state_id
 * @property \Modules\Accounts\App\Models\City $city_id
 */
class Address extends Model
{
    use SoftDeletes;
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'lat',
        'lon',
        'details',
        'user_id',
        'client_id',
        'state_id',
        'city_id'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}

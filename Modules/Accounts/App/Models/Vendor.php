<?php

namespace Modules\Accounts\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Orders\App\Models\Order;
use Kirschbaum\PowerJoins\PowerJoins;
/**
 * @property string $id
 * @property string $name
 * @property \App\Models\User $user_id
 * @property string $type
 * @property string $lat
 * @property string $lon
 * @property string $tax_no
 * @property string $company_licence_no
 * @property string $company_licence_expire_date
 * @property string $address
 * @property string $id_image
 * @property string $company_licence_image
 * @property string $driver_license_image
 * @property int $driver_license_no
 * @property date $driver_license_expire_date
 * @property string $car_license_image
 * @property int $car_license_no
 * @property date $car_license_expire_date
 * @property int $company_code_winsh
 * @property int $company_code_emergency
 */
class Vendor extends Model
{
    use SoftDeletes, PowerJoins;
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'user_id',
        'type',
        'lat',
        'lon',
        'tax_no',
        'company_licence_no',
        'company_licence_expire_date',
        'address',
        'id_image',
        'company_licence_image',
        'driver_license_image',
        'driver_license_no',
        'driver_license_expire_date',
        'car_license_image',
        'car_license_no',
        'car_license_expire_date',
        'company_code_winsh',
        'company_code_emergency'
    ];

    const BT_VENDOR = 'bt-vendor';


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}

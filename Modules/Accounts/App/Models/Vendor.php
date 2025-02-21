<?php

namespace Modules\Accounts\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Orders\App\Models\Order;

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
 */
class Vendor extends Model
{
    use SoftDeletes;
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
        'company_licence_image'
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

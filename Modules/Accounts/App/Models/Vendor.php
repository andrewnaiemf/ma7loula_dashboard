<?php

namespace Modules\Accounts\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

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


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

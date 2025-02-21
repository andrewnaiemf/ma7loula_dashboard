<?php

namespace Modules\Accounts\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Orders\App\Models\Order;

/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $email_verified_at
 * @property string $password
 * @property \Modules\Accounts\App\Models\Role $role_id
 */
class User extends Model
{
    use SoftDeletes;
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'email',
        'phone',
        'email_verified_at',
        'password',
        'role_id'
    ];


    protected $hidden = [
        'password'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

}

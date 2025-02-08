<?php

namespace Modules\Cars\App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $name
 */
class CarBrand extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name'
    ];


}

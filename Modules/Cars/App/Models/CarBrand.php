<?php

namespace Modules\Cars\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string $id
 * @property string $name
 */
class CarBrand extends Model
{
    use SoftDeletes;
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name'
    ];


}

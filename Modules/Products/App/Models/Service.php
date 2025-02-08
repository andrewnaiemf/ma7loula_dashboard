<?php

namespace Modules\Products\App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $name
* @property string $price
 */
class Service extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'price'
    ];

    

    

    
}

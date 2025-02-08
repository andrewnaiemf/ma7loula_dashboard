<?php

namespace Modules\Cars\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $name
 * @property CarBrand $car_brand_id
 */
class CarModel extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'car_brand_id'
    ];


    public function brand(): BelongsTo
    {
        return $this->belongsTo(CarBrand::class, 'car_brand_id');
    }
}

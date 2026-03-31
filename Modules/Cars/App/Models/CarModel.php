<?php

namespace Modules\Cars\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kirschbaum\PowerJoins\PowerJoins;

/**
 * @property string $id
 * @property string $name
 * @property CarBrand $car_brand_id
 */
class CarModel extends Model
{
    use SoftDeletes, PowerJoins;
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

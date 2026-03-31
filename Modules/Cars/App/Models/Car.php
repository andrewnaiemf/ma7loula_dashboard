<?php

namespace Modules\Cars\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kirschbaum\PowerJoins\PowerJoins;
/**
 * @property string $id
 * @property string $year
 * @property string $engine
 * @property CarBrand $car_brand_id
 * @property CarModel $car_model_id
 */
class Car extends Model
{
    use SoftDeletes, PowerJoins;
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'year',
        'engine',
        'car_brand_id',
        'car_model_id'
    ];


    public function brand(): BelongsTo
    {
        return $this->belongsTo(CarBrand::class, 'car_brand_id');
    }

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }
}

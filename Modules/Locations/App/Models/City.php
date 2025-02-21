<?php

namespace Modules\Locations\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string $id
* @property string $name
* @property \Modules\Locations\App\Models\State $state_id
 */
class City extends Model
{
    use SoftDeletes;
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'state_id'
    ];



    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }
}

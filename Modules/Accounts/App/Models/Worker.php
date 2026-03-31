<?php

namespace Modules\Accounts\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounts\Database\factories\WorkerFactory;
use Kirschbaum\PowerJoins\PowerJoins;
class Worker extends Model
{
    use SoftDeletes, PowerJoins;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['user_id', 'vendor_id', 'car_plate_number', 'type', 'balance', 'lat', 'lon'];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function workerAttributes()
    {
        return $this->hasMany(WorkerAttribute::class);
    }
}

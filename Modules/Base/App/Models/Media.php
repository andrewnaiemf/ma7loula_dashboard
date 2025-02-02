<?php

namespace Modules\Base\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Media extends Model
{

    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'id',
        'model_type',
        'model_id',
        'path',
        'filename',
    ];

    public function create($record, $path, $model)
    {
        return static::create([
            'model_type' => ProductCategory::class,
            'model_id' => $record->id,
            'path' => $path,
            'filename' => basename($path),
        ]);
    }
}

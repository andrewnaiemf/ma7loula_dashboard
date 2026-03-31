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
        'platform',
    ];

    public static function createItem($record, $path, $model)
    {
        // Log the input parameters
        \Log::info('Media::createItem called with path: ' . $path . ', model: ' . $model);
        
        // Ensure path is stored correctly in the database
        $path = str_replace('\\', '/', $path); // Normalize path separators
        
        // Extract directory and filename
        $directory = dirname($path);
        $filename = basename($path);
        
        \Log::info('Parsed path: directory=' . $directory . ', filename=' . $filename);
        
        // Create the media record based on the model type
        $mediaData = [
            'model_type' => $model,
            'model_id' => $record->id,
            'platform' => 'dashboard',
        ];
        
        // For products, store the path as is
        if (str_contains($model, 'Products\\App\\Models\\Product')) {
            \Log::info('Storing product media with full path');
            $mediaData['path'] = $path;
            $mediaData['filename'] = '';
        }
        // For vendors, store the path as is
        else if (str_contains($model, 'Accounts\\App\\Models\\Vendor')) {
            \Log::info('Storing vendor media with full path');
            $mediaData['path'] = $path;
            $mediaData['filename'] = '';
        }
        // For other models, split into path and filename
        else {
            \Log::info('Storing media with split path/filename');
            //$mediaData['path'] = $directory;
            if (!str_contains($path, 'storage')) {
              $path =  'storage/' . $path;
            }
            $mediaData['path'] = $path;
            $mediaData['filename'] = $filename;
        }
        
        // Create and return the media record
        $media = static::create($mediaData);
        \Log::info('Created media record with ID: ' . $media->id);
        
        return $media;
    }
}

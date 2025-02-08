<?php

namespace Modules\Base\App\Traits;

use Illuminate\Http\Request;
use Modules\Base\App\Models\Media;

trait MediaTrait
{
    public function handleUploadFile(Request $request, $record, $mediaColumnName = 'media_id')
    {
        if ($request->file('media')) {
            $path = $request->file('media')->store('assets/images', 'public');
            Media::where([
                'model_type' => get_class($record),
                'model_id' => $record->id,
            ])->delete();
            $media = Media::createItem($record, $path, get_class($record));
            $record->{$mediaColumnName} = $media->id;
            $record->save();
        }
        return true;
    }
}

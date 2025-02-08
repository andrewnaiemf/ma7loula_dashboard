<?php

use Modules\Base\App\Models\Media;

if (!function_exists('display_image')) {
    function display_image(Media|null $media)
    {
        if (!$media) {
            return '';
        }
        if ($media->platform == 'dashboard') {
            return asset($media->path);
        }

        if (!str_contains($media->path, $media->filename)) {
            return env('API_URL') . '/' . $media->path . '/' . $media->filename;
        }

        return env('API_URL') . '/' . $media->path;
    }
}


if (!function_exists('vendor_image')) {
    function vendor_image($type = 'bt-vendor', $image = '')
    {
        return env('API_URL') . '/storage/' . $type . '/' . $image;
    }
}

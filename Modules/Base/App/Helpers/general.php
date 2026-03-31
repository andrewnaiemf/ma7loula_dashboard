<?php

use Modules\Base\App\Models\Media;

if (!function_exists('display_image')) {
    function display_image(Media|null $media)
    {
        if (!$media) {
            return '';
        }
        
        // Log the media object for debugging
        \Log::info('display_image called with media: ' . json_encode([
            'id' => $media->id,
            'path' => $media->path,
            'filename' => $media->filename,
            'platform' => $media->platform,
            'model_type' => $media->model_type
        ]));
        
        // Use the API URL for all media
        $baseUrl = rtrim(env('API_URL', 'http://api.ma7loula.com'), '/');
        \Log::info('Using base URL: ' . $baseUrl);
        
        // For dashboard platform (local storage in API)
        if ($media->platform == 'dashboard') {
            // For products
            
            if (str_contains($media->model_type, 'Products\\App\\Models\\Product')) {
                // Make sure the path doesn't already include the storage prefix
                $path = ltrim($media->path, '/');
                if (str_starts_with($path, 'storage/')) {
                    $url = $baseUrl . '/' . $path;
                } else {
                    //$url = $baseUrl . '/storage/app/public/' . $path;
                    $url = $baseUrl . '/storage/' . $path;
                }
                \Log::info('Product image URL: ' . $url);
                return $url;
            }
            
            // For vendors
            if (str_contains($media->model_type, 'Accounts\\App\\Models\\Vendor')) {
                // Make sure the path doesn't already include the storage prefix
                $path = ltrim($media->path, '/');
                if (str_starts_with($path, 'storage/')) {
                    $url = $baseUrl . '/' . $path;
                } else {
                    $url = $baseUrl . '/storage/app/public/' . $path;
                }
                \Log::info('Vendor image URL: ' . $url);
                return $url;
            }
            
            // For other dashboard images, use the old format
            $path = ltrim($media->path, '/');
            $filename = ltrim($media->filename, '/');
            //$url = $baseUrl . '/storage/' . $path . '/' . $filename;
            $url = $baseUrl . '/' . $path;
            \Log::info('Other image URL: ' . $url);
            return $url;
        }

        // Handle API images (legacy support)
        if (!empty($media->filename) && !str_contains($media->path, $media->filename)) {
            $url = $baseUrl . '/' . ltrim($media->path, '/') . '/' . $media->filename;
            \Log::info('Legacy image URL: ' . $url);
            return $url;
        }

        $url = $baseUrl . '/' . ltrim($media->path, '/');
        \Log::info('Default image URL: ' . $url);
        return $url;
    }
}

if (!function_exists('api_image')) {
    function api_image($path = '') {
        if ($path) {
            return env('API_URL') . '/' . $path;
        }
    }
}

if (!function_exists('vendor_image')) {
    function vendor_image($type = 'bt-vendor', $image = '')
    {
        return env('API_URL') . '/storage/' . $type . '/' . $image;
    }
}


if (!function_exists('convertSnakeToTitle')) {
    function convertSnakeToTitle($text): string
    {
        $text = str_replace('_', ' ', $text);
        return ucwords($text);
    }
}

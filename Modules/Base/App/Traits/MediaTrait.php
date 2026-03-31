<?php

namespace Modules\Base\App\Traits;

use Illuminate\Http\Request;
use Modules\Base\App\Models\Media;

trait MediaTrait
{
    public function handleUploadFile(Request $request, $record, $mediaColumnName = 'media_id')
    {
        if ($request->hasFile('media') && $request->file('media')->isValid()) {
            try {
                // Log the upload attempt
                \Log::info('Starting file upload for ' . get_class($record) . ' ID: ' . $record->id);
                
                // Determine the storage path based on the record type
                $storePath = 'assets/images'; // Default path
                $modelClass = get_class($record);
                $model_type = $modelClass;
                // Set specific paths for different models
                if ($modelClass === 'Modules\\Products\\App\\Models\\Product') {
                    $model_type = 'App\\Models\\Product';
                    $storePath = 'products';
                } elseif ($modelClass === 'Modules\\Products\\App\\Models\\ProductCategory') {
                    $storePath = 'categories';
                    $model_type = 'App\\Models\\ProductCategory';
                } elseif ($modelClass === 'Modules\\Accounts\\App\\Models\\Vendor') {
                    $storePath = 'bt-vendor';
                    $model_type = 'App\\Models\\Vendor';
                }                
                
                
                // Set specific paths for different models
                // if ($modelClass === 'Modules\\Products\\App\\Models\\Product') {
                //     $storePath = 'products';
                // } elseif ($modelClass === 'Modules\\Products\\App\\Models\\ProductCategory') {
                //     $storePath = 'categories';
                // } elseif ($modelClass === 'Modules\\Accounts\\App\\Models\\Vendor') {
                //     $storePath = 'bt-vendor';
                // }
                
                // Get the uploaded file
                $file = $request->file('media');
                
                // Log file information
                \Log::info('File details: ' . json_encode([
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                    'temp_path' => $file->getRealPath()
                ]));
                
                // Generate a unique filename with proper extension
                $extension = $file->getClientOriginalExtension();
                if (empty($extension)) {
                    $extension = 'jpg'; // Default extension if none provided
                }
                $filename = uniqid() . '.' . $extension;
                
                // Build the API storage path - handle both Windows and Linux paths
                $apiStoragePath = rtrim(base_path('../api.ma7loula.com/storage/app/public/' . $storePath), '/');
                
                // Convert backslashes to forward slashes for consistency
                $apiStoragePath = str_replace('\\', '/', $apiStoragePath);
                
                // Log the target path
                \Log::info('Target storage path: ' . $apiStoragePath);
                
                // Ensure the storage directory exists
                if (!file_exists($apiStoragePath)) {
                    \Log::info('Creating directory: ' . $apiStoragePath);
                    mkdir($apiStoragePath, 0777, true);
                }
                
                // Use Laravel's built-in storage methods instead of direct file operations
                $uploadSuccess = false;
                
                // First try using Laravel's move method
                try {
                    \Log::info('Attempting to move file to: ' . $apiStoragePath . '/' . $filename);
                    $uploadSuccess = $file->move($apiStoragePath, $filename);
                    \Log::info('File moved successfully: ' . ($uploadSuccess ? 'Yes' : 'No'));
                } catch (\Exception $e) {
                    \Log::error('Error moving file: ' . $e->getMessage());
                    
                    // Fallback: try to copy the file directly
                    \Log::info('Trying alternative file copy method');
                    $tempPath = $file->getRealPath();
                    
                    if (file_exists($tempPath)) {
                        $uploadSuccess = copy($tempPath, $apiStoragePath . '/' . $filename);
                        \Log::info('File copied using fallback method: ' . ($uploadSuccess ? 'Yes' : 'No'));
                    } else {
                        \Log::error('Temp file does not exist at: ' . $tempPath);
                        
                        // Last resort: try to save the file content directly
                        $content = file_get_contents($file->getPathname());
                        if ($content !== false) {
                            $uploadSuccess = file_put_contents($apiStoragePath . '/' . $filename, $content) !== false;
                            \Log::info('File saved using content method: ' . ($uploadSuccess ? 'Yes' : 'No'));
                        }
                    }
                }
                
                if (!$uploadSuccess) {
                    \Log::error('Failed to upload file after all attempts');
                    return false;
                }
                
                // The path to store in the database (relative to storage/app/public)
                $relativePath = $storePath . '/' . $filename;
                
                // Delete any existing media for this record
                $existingMedia = Media::where([
                    'model_type' => $model_type,
                    'model_id' => $record->id,
                ])->first();
                
                if ($existingMedia) {
                    // Delete the old file if it exists in the API storage
                    $oldFilePath = base_path('../api.ma7loula.com/storage/app/public/' . $existingMedia->path);
                    $oldFilePath = str_replace('\\', '/', $oldFilePath);
                    
                    if (file_exists($oldFilePath)) {
                        @unlink($oldFilePath);
                    }
                    // Delete the old media record
                    $existingMedia->delete();
                }
                
                // Create new media record with the relative path
                $media = Media::createItem($record, $relativePath, $model_type);
                
                // Update the record with the new media ID
                $record->{$mediaColumnName} = $media->id;
                $record->save();
                
                // Ensure the file is readable
                $fullPath = $apiStoragePath . '/' . $filename;
                if (file_exists($fullPath)) {
                    chmod($fullPath, 0644);
                }
                
                \Log::info('File upload completed successfully');
                return true;
            } catch (\Exception $e) {
                \Log::error('Exception in handleUploadFile: ' . $e->getMessage());
                return false;
            }
        }
        
        \Log::warning('No valid media file found in the request');
        return false;
    }
}

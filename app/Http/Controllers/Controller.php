<?php

namespace App\Http\Controllers;

use Spatie\MediaLibrary\HasMedia;

abstract class Controller
{
    /**
     * Upload multiple base64 files from a request to a model's media collection.
     *
     * Request field should be an array of ['data' => 'data:image/png;base64,...', 'file_name' => 'example.png']
     *
     * @param  HasMedia|null  $model
     * @param  string  $mediaName  Field name in the request
     * @param  mixed  $request
     * @param  array  $optionals  ['mediaCollectionName' => string]
     * @return bool
     */
    public function uploadMedia($model, $mediaName, $request, $optionals = [])
    {
        $mediaCollectionName = (isset($optionals['mediaCollectionName'])) ? $optionals['mediaCollectionName'] : $mediaName;

        if (empty($model) || empty($mediaName) || empty($request)) {
            return false;
        }

        $files = $request->input($mediaName);

        if (empty($files) || !is_array($files)) {
            return false;
        }

        foreach ($files as $file) {
            if (isset($file['data']) && is_string($file['data']) && isset($file['file_name'])) {
                $base64Data = preg_replace('#^data:\w+/\w+;base64,#i', '', $file['data']);
                $fileData = base64_decode($base64Data);

                $tempFile = tempnam(sys_get_temp_dir(), 'media-library-');
                file_put_contents($tempFile, $fileData);

                $model->addMedia($tempFile)
                    ->usingFileName($file['file_name'])
                    ->toMediaCollection($mediaCollectionName);
            }
        }

        return true;
    }

    /**
     * Upload a single base64 file to a model's media collection.
     *
     * @param  HasMedia|null  $model
     * @param  string  $mediaName  Collection name
     * @param  array|null  $file  ['data' => 'data:image/png;base64,...', 'file_name' => 'example.png']
     * @param  array  $optionals  ['mediaCollectionName' => string]
     * @return bool
     */
    public function uploadMediaFile($model, $mediaName, $file, $optionals = [])
    {
        $mediaCollectionName = (isset($optionals['mediaCollectionName'])) ? $optionals['mediaCollectionName'] : $mediaName;

        if (empty($model) || empty($mediaName) || empty($file)) {
            return false;
        }

        if (isset($file['data']) && is_string($file['data']) && isset($file['file_name'])) {
            $base64Data = preg_replace('#^data:\w+/\w+;base64,#i', '', $file['data']);
            $fileData = base64_decode($base64Data);

            $tempFile = tempnam(sys_get_temp_dir(), 'media-library-');
            file_put_contents($tempFile, $fileData);

            $model->addMedia($tempFile)
                ->usingFileName($file['file_name'])
                ->toMediaCollection($mediaCollectionName);
        }

        return true;
    }

    /**
     * Delete media items from a model by their IDs.
     *
     * @param  HasMedia|null  $model
     * @param  array|null  $mediaDeleteIds
     * @return bool
     */
    public function deleteMedia($model, $mediaDeleteIds)
    {
        if (empty($model) || empty($mediaDeleteIds)) {
            return false;
        }

        foreach ($mediaDeleteIds as $mediaId) {
            if ($model->media()->find($mediaId)) {
                $model->deleteMedia($mediaId);
            }
        }

        return true;
    }
}

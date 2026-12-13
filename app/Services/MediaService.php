<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class MediaService 
{

    public function upload(
        Model $model,
        UploadedFile $file,
        string $collection = 'default'
    ){
        return $model
        ->addMedia($file)
        ->preservingOriginal()
        ->toMediaCollection($collection);
    }





}
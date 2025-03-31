<?php

namespace App\Http\Traits;

trait FileTrait
{
    public function getImageData($image)
    {
        return $image ? asset('storage/' . $image) : '';
        
        // $media = Media::find($image);
        // return [
        //     'src' => $image ? asset('storage/' . $media->path) : '',
        //     'alt' => $media->alt ?? '',
        //     'caption' => $media->caption ?? '',
        //     'title' => $media->title ?? '',
        // ];
        // if ($media) {
        // } else {
        //     return [];
        // }
    }

}

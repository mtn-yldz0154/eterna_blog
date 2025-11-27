<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\WebpEncoder;
use Illuminate\Support\Str;

class FileHelper
{
    // public function uploadFile(UploadedFile $file, $directory, $quality = 65)
    // {
    //     $imageName = Str::uuid() . uniqid() . '.' . $file->getClientOriginalExtension();

    //     $img = Image::read($file);

    //     $imagePath = $directory . '/' . $imageName;
    //     Storage::disk('public')->put($imagePath, $img->encode(new WebpEncoder(65)));

    //     // Optionally, create a thumbnail
    //     $img->resize(200, 200);
    //     $thumbnailPath = $directory . '/thumbnail/' . $imageName;
    //     Storage::disk('public')->put($thumbnailPath, $img->encode(new WebpEncoder(65)));

    //     return $imageName;
    // }
    public function uploadFile(UploadedFile $image)
    {
        $file = $image;
        $extension = $file->getClientOriginalExtension();
        $uuid = uniqid('', true); // Benzersiz bir ID oluşturur
        $filename = $uuid . '.' . $extension;

        $path = Storage::disk('public')->putFileAs('', $file, $filename);
        if ($path) {
            return ["extension" => $extension, "filename" => $filename];
        } else {
            $filename = null;
            $extension = null;
            return ["extension" => $extension, "filename" => $filename];
        }
    }
    public function uploadVideo(UploadedFile $file, $directory)
    {
        // Benzersiz bir video adı oluştur
        $videoName = Str::uuid() . uniqid() . '.' . $file->getClientOriginalExtension();

        // Videoyu belirtilen dizine kaydet
        $videoPath = $directory . '/' . $videoName;
        Storage::disk('public')->putFileAs($directory, $file, $videoName);

        return $videoName;
    }
}

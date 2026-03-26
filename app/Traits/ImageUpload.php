<?php
namespace App\Traits;

trait ImageUpload{
    public function  ImageUpload($image,$location,$name){
        
            $extension     = $image->extension();
            $time          = time();
            $new_imagename = str_replace(" ", "-", $name) . $time . '.' . $extension;
            $image->move(public_path('/storage/uploads/'.$location),$new_imagename);
            return $new_imagename;
    }
}


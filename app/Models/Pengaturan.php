<?php

namespace App\Models;

class Pengaturan
{
    /** 
     * 
    */
    public static function url(string $kunci): ?string
    {
        $nama = str_replace('_', '-', $kunci); // bg_frontend -> bg-frontend

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $file = public_path("image/{$nama}.{$ext}");
            if (file_exists($file)) {
                return asset("image/{$nama}.{$ext}") . '?v=' . filemtime($file);
            }
        }

        return null;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_menu',
        'kategori',
        'harga',
        'status',
        'image',
    ];

    /**
     * Price accessor as float
     */
    public function getHargaAttribute($value)
    {
        return (float) $value;
    }

    /**
     * Get public URL for image. Tries stored `image` value first; if empty, tries to find
     * an image in `public/build/images` using slugified name and common extensions.
     */
    public function getImageUrlAttribute()
    {
        // If explicit image path is set
        if ($this->image) {
            $img = $this->image;

            // if absolute or full URL
            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                return $img;
            }

            // if stored path already contains build/ or starts with a slash
            if (str_starts_with($img, '/') || str_starts_with($img, 'build/')) {
                return asset(ltrim($img, '/'));
            }

            // otherwise assume it is a filename inside build/images
            return asset('build/images/' . ltrim($img, '/'));
        }

        // No explicit image set — try to find by slugified name with common extensions
        $nameSlug = \Illuminate\Support\Str::slug($this->nama_menu);
        $extensions = ['.png', '.jpg', '.jpeg', '.webp', '.svg'];

        foreach ($extensions as $ext) {
            $path = public_path('build/images/' . $nameSlug . $ext);
            if (file_exists($path)) {
                return asset('build/images/' . $nameSlug . $ext);
            }
        }

        // Fallback placeholder
        return asset('images/menus/placeholder.svg');
    }
}

<?php

namespace App\Models;

use App\Support\Brand;
use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    public const CATEGORY_SOLO = 'solo';

    public const CATEGORY_GROUP = 'group';

    public const CATEGORIES = [self::CATEGORY_SOLO, self::CATEGORY_GROUP];

    protected $fillable = ['category', 'path'];

    public function url(): string
    {
        return Brand::publicUrl().'/storage/'.$this->path;
    }
}

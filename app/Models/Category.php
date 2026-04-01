<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Formation;
use App\Traits\HasSlug;
use App\Traits\HasSEO;

class Category extends Model
{
    use HasFactory, HasSEO, HasSlug;
    public function formations()
    {
        return $this->hasMany(Formation::class);
    }
    protected $fillable = ['name_fr', 'name_en', 'slug_fr', 'slug_en'];
}

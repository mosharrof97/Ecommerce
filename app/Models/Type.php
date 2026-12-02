<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Type extends Model
{
    use HasFactory;
    protected $table = 'types';

    protected $fillable = ['slug', 'logo_url', 'status'];

    public function translations()
    {
        return $this->hasMany(TypeTranslation::class);
    }

    public function translation()
    {
        return $this->hasOne(TypeTranslation::class)
            ->where('language_code', App::getLocale());
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}

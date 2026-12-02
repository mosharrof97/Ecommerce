<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'page_id',
        'sub_title',
        'title',
        'description',
        'offer_time',
        'image',

        'status',
        'slug',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id');
    }
}

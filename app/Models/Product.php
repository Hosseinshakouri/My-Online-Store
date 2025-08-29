<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // فیلدی برای محافظت وجود ندارد، همه فیلدها اجازه Mass Assignment دارند.
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class,'');
    }
}

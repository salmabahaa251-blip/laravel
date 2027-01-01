<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class meals extends Model
{
    public $fillable = ["category_id", "name", "price"];

    public function category()
    {
        return $this->belongsTo(category::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    public $fillable = ["name", "descreption"];
    public function meal(){
        return $this->hasMany(meals::class);
    }
}

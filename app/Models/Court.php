<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    // Columns that can be filled using Court::create() and $court->update()
    // (mass assignment, same as the $fillable in lab 9.1)
    protected $fillable = ['name', 'day_price', 'evening_price', 'status'];
}

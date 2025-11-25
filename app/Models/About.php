<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable=[
        "full_name","dob","email","address","phone","discription","profile_image"
    ];
}

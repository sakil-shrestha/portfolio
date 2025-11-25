<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experiences extends Model
{
    protected $fillable=[
        "title","company","start_year","end_year","description"
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    protected $fillable=[
        "title","slug","description","project_image","link_github","link_live","category"
    ];
}

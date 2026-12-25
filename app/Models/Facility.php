<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'icon',
    'category',
    'description',
])]
class Facility extends Model
{
    //
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
  protected $fillable = [
    'name',
    'position',
    'bio',
    'photo',
    'email',
    'experience_years'
  ];
}

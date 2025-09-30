<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Certificate extends Model { protected $fillable = ['title','standard','what_confirms','valid_until','file_path']; protected $casts=['valid_until'=>'date']; }

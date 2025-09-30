<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Office extends Model {
    protected $fillable = ['title','address','city','country','email','phone1','phone2','hours','lat','lng','is_main'];
}

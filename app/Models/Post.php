<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Post extends Model { protected $fillable=['post_category_id','slug','title','excerpt','body','reading_minutes','views','published_at','is_active']; protected $casts=['published_at'=>'datetime']; public function category(): BelongsTo { return $this->belongsTo(PostCategory::class,'post_category_id'); } }

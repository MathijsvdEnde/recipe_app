<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe_tag extends Model
{
    protected $fillable = ['recipe_id', 'tag_id'];
        // protected $guarded = [];

    public function tag() {
        return $this->belongsTo(Tag::class);
    }

    public function recipe() {
        return $this->belongsTo(Recipe::class);
    }

}

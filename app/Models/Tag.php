<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public function recipe_tags() {
        return $this->hasMany(Recipe_tag::class);
    }
}

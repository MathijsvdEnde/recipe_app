<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    public function recipe_ingredients() {
        return $this->hasMany(Recipe_ingredient::class);
    }
}

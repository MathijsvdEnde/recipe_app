<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe_ingredient extends Model
{

    // protected $fillable = ['recipe_id', 'ingredient_id', 'amount'];
        protected $guarded = [];

    public function recipe() {
        return $this->belongsTo(Recipe::class);
    }

    public function ingredient() {
        return $this->belongsTo(Ingredient::class);
    }
}

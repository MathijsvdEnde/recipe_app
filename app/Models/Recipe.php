<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recipe extends Model {
    use HasFactory;

    protected $table = 'recipes';
    protected $fillable = ['title', 'image_path', 'preparation_time', 'description', 'user_id', 'created_at', 'updated_at'];
    // protected $guarded = [];


    public function user() {
        return $this->belongsTo(User::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }

    public function recipe_tags() {
        return $this->hasMany(Recipe_tag::class);
    }

    public function recipe_ingredients() {
        return $this->hasMany(Recipe_ingredient::class);
    }
}
?>
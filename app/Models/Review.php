<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{

    // protected $fillable = ['title', 'body', 'rating', 'user_id', 'recipe_id', 'created_at', 'updated_at'];
    protected $guarded = [];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function recipe() {
        return $this->belongsTo(Recipe::class);
    }
}

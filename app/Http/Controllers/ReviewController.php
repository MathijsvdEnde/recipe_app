<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Recipe;
use App\Models\Review;

class ReviewController extends Controller
{

    public function create(Recipe $recipe, Review $review) 
    {
        Gate::authorize('write-review', $recipe);

        return view('reviews.create', ['recipe' => $recipe]);
    }


    public function store(Recipe $recipe) 
    {
        Gate::authorize('write-review', $recipe);

        request()->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'min:3', 'max:30'],
            'review' => ['required', 'string', 'min:3', 'max:65535']
        ]);

        $user = auth()->user();

        Review::create([
            'title' => request('title'),
            'body' => request('review'),
            'rating' => request('rating'),
            'user_id' => $user->id,
            'recipe_id' => $recipe->id,
        ]);

        return redirect('/recipes/' . $recipe->id);     
    }


    public function edit(Recipe $recipe, Review $review) 
    {
        Gate::authorize('edit-review', $review);
        
        return view('reviews.edit', ['recipe' => $recipe, 'review' => $review, 'rating' => $review->rating, 
        'title' => $review->title, 'body' => $review->body]);
    }


    public function update(Recipe $recipe, Review $review) 
    {
        Gate::authorize('edit-review', $review);

        request()->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'min:3', 'max:30'],
            'review' => ['required', 'string', 'min:3', 'max:65535']
        ]);

        $review->update([
            'rating' => request('rating'),
            'title' => request('title'),
            'body' => request('review')
        ]);

        return redirect('/recipes/' . $recipe->id);  
    }


    public function destroy(Recipe $recipe, Review $review) 
    {
        Gate::authorize('edit-review', $review);

        $review->delete();
        return redirect('/recipes/' . $recipe->id);
    }

}

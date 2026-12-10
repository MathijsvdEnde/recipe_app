<?php

namespace App\Http\Controllers;

use App\Mail\RecipePosted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Recipe;
use App\Models\Ingredient;
use App\Models\Tag;
use App\Models\Recipe_tag;
use App\Models\Recipe_ingredient;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class RecipeController extends Controller
{

    public function index()
    {
        $recipes = Recipe::with('user')->paginate(10);
        return view('recipes.index', ['recipes' => $recipes]);
    }


    public function create(Recipe $recipe)
    {
        $ingredients = Ingredient::all()->sortBy('name');
        $tags = Tag::all();
        return view('recipes.create', ['ingredients' => $ingredients, 'tags' => $tags]);
    }


    public function show(Recipe $recipe)
    {
        $recipe_img = $recipe['image_path'];
        $recipe->load([
            'recipe_ingredients.ingredient',
            'reviews.user',
            'recipe_tags.tag'
        ]);

        return view('recipes.show', ['recipe' => $recipe, 'recipe_img' => $recipe_img]);
    }


    public function store()
    {
        request()->validate([
            'title' => ['required', 'string', 'min:3', 'max:30'],
            'recipe_image' => ['required', 'image', 'mimes:png,jpg'],
            'preparation_time' => ['required', 'integer', 'gt:0'],
            'description' => ['required', 'min:10'],
            'ingredients' => ['required', 'min:2'],
            'amounts' => ['required', 'min:3'],
            'tags' => ['required']
        ]);

        $user = auth()->user();

        $recipe = Recipe::create([
            'title' => request('title'),
            'image_path' => '',
            'preparation_time' => request('preparation_time'),
            'description' => request('description'),
            'user_id' => $user->id
        ]);

        if (request()->hasFile('recipe_image')) {
            $image = request()->file('recipe_image');
            $filename = $recipe->id . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/recipes'), $filename);

            $recipe['image_path'] = "images/recipes/{$filename}";
            $recipe->save();
        }

        foreach(request('tags') as $t) {
            $tag = Tag::where('name', $t)->first();
            Recipe_tag::create(['recipe_id' => $recipe->id, 'tag_id' => $tag->id]);
        }

        $ingredients = request('ingredients');
        $amounts = request('amounts');

        foreach($ingredients as $index => $i) {
            $ingredient = Ingredient::where('name', $i)->first();
            Recipe_ingredient::create(['recipe_id' => $recipe->id, 'ingredient_id' => $ingredient->id, 'amount' => $amounts[$index]]);
        }

        Mail::to($user->email)->queue(new RecipePosted($recipe, $user));

        return redirect('/recipes/create');
    }


    public function edit(Recipe $recipe)
    {
        Gate::authorize('edit-recipe', $recipe);

        $recipe_img = $recipe['image_path'];
        $ingredients = Ingredient::all()->sortBy('name');
        $tags = Tag::all();
        $recipe_ingredients = Recipe_ingredient::where('recipe_id', $recipe->id)->get();

        return view('recipes.edit', ['recipe' => $recipe, 'recipe_img' => $recipe_img,
        'ingredients' => $ingredients, 'tags' => $tags, 'recipe_ingredients' => $recipe_ingredients]);
    }


    public function update(Recipe $recipe)
    {

        Gate::authorize('edit-recipe', $recipe);

        request()->validate([
            'title' => ['required', 'string', 'min:3'],
            'preparation_time' => ['required', 'integer', 'gt:0'],
            'description' => ['required'],
            'ingredients' => ['required', 'min:2'],
            'amounts' => ['required']
        ]);

        $recipe->update([
            'title' => request('title'),
            'preparation_time' => request('preparation_time'),
            'description' => request('description')
        ]);

        if (request()->hasFile('recipe_image')) {

            #TODO: remove old image

            $image = request()->file('recipe_image');
            $filename = $recipe . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/recipes'), $filename);

            $recipe['image_path'] = "images/recipes/{$filename}";
            $recipe->save();
        }

        Recipe_ingredient::where('recipe_id', $recipe->id)->delete();

        $ingredients = request('ingredients');
        $amounts = request('amounts');

        foreach($ingredients as $index => $i) {
            $ingredient = Ingredient::where('name', $i)->first();
            Recipe_ingredient::create(['recipe_id' => $recipe->id, 'ingredient_id' => $ingredient->id, 'amount' => $amounts[$index]]);
        }

        return redirect('/recipes/' . $recipe->id);
    }


    public function destroy(Recipe $recipe)
    {
        Gate::authorize('edit-recipe', $recipe);

        $recipe->delete();
        return redirect('/recipes');
    }

}

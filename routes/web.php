<?php

use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\UserController;
use App\Mail\RecipePosted;
use App\Mail\ResetPassword;
use App\Models\Recipe;
use Illuminate\Support\Facades\Route;
use App\Models\User;


Route::get('test', function() {
    \Illuminate\Support\Facades\Mail::to('JohnDoe@gmail.com')->send(new RecipePosted());
    return 'Done';
});

Route::get('/', function () {
    $recipes = Recipe::inRandomOrder()->limit(5)->get();
    return view('home', ['recipes' => $recipes, 'user' => Auth::user()]);
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');

Route::get('/user/{user}/recipes', function(User $user) {
    $recipes = Auth::user()->recipes()->with(['user', 'recipe_tags', 'recipe_ingredients'])->paginate(10);
    return view('user.recipes', ['recipes' => $recipes, 'user' => $user]);
});


Route::controller(SessionController::class)->group(function() {
    Route::get('/auth/login', 'create');
    Route::post('/auth/login', 'store');
    Route::post('/logout', 'destroy');
});


Route::controller(Usercontroller::class)->group(function() {
    Route::get('/auth/register', 'create');
    Route::post('/auth/register', 'store');
    Route::get('/auth/reset-password', 'edit');
    Route::post('/auth/reset-password', 'update');
});


Route::controller(RecipeController::class)->group(function() {
    Route::get('/recipes', 'index');
    Route::get('/recipes/create', 'create');
    Route::get('/recipes/{recipe}', 'show');
    Route::post('/recipes', 'store');
    Route::get('/recipes/{recipe}/edit', 'edit');
    Route::patch('/recipes/{recipe}', 'update');
    Route::delete('/recipes/{recipe}', 'destroy');
});


Route::controller(ReviewController::class)->group(function() {
    Route::get('/recipes/{recipe}/create-review', 'create');
    Route::post('/recipes/{recipe}/store-review', 'store');
    Route::get('/recipes/{recipe}/{review}', 'edit');
    Route::patch('/recipes/{recipe}/{review}', 'update');
    Route::delete('/recipes/{recipe}/{review}', 'destroy');
});











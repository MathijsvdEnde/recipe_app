<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;


class UserController extends Controller
{
    public function create()
    {
        if (auth()->check()) {
            auth()->logout();
        }
        return view('auth.register');
    }

    public function store(User $user)
    {

        $attributes = request()->validate([
            'first_name' => ['required', 'string', 'min:3', 'max:64'],
            'last_name' => ['required', 'string', 'min:3', 'max:64'],
            'email' => ['required', 'email', 'min:5', 'max:64', 'unique:users,email'],
            'password' => ['required', 'min:6', 'max:64', 'confirmed']
        ]);

        $user = User::create($attributes);

        Auth::login($user);

        return redirect('/');
    }

    public function edit(User $user)
    {
        return view('auth.reset-password');
    }

    public function update(User $user)
    {
        return redirect('/auth/login');
    }

}

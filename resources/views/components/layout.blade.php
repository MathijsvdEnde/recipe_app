<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    @vite('resources/css/app.css')
    <title>{{ $title }}</title>
</head>
<body class="h-full">
    <div class="min-h-full">
        <nav class="bg-gray-800">
            <div class="mx-auto max-w-11/12 px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="shrink-0">
                            <a href="/"><img src="{{ asset('images/simple_logo.png') }}" alt="logo" class="size-8" /></a>
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-10 flex items-baseline space-x-4">
                                <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                                <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
                                <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
                                <x-nav-link href="/recipes" :active="request()->is('recipes')">Recipes</x-nav-link>
                                @auth
                                <x-nav-link href="/user/{{ auth()->id() }}/recipes" :active="request()->is('user/{{ auth()->id() }}/recipes')">My recipes</x-nav-link>
                                <x-nav-link href="/recipes/create" :active="request()->is('recipes/create')">New recipe</x-nav-link>
                                @endauth
                            </div>
                        </div>
                    </div>
                    <div>
                        @guest
                        <x-nav-link href="/auth/login" :active="request()->is('auth/login')">Log in</x-nav-link>
                        <x-nav-link href="/auth/register" :active="request()->is('auth/register')">Create an account</x-nav-link>
                        @endguest
                        @auth
                        <form method="POST" action="/logout">
                            @csrf
                            <x-button type="submit">Log out</x-button>
                        </form>
                        @endauth
                    </div>
                </div>
            </div>

        </nav>

        <header class="relative bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex justify-between">
                    <h1 class="text-lg font-bold content-center text-gray-900 sm:text-3xl">{{ $heading }} {{ $avg_rating ?? ''}}</h1>
                    {{ $button ?? '' }}
                </div>
            </div>
        </header>
        <main>
            {{ $tags ?? '' }}
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <!-- Content -->
            {{ $slot }}
            </div>
        </main>
    </div>

</body>
<x-footer></x-footer>
</html>


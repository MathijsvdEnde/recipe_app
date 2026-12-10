<x-layout>
    <x-slot:title>Tasty - recipe</x-slot:title>
    <x-slot:heading>{{ $recipe->title }}</x-slot:heading>
    <x-slot:avg_rating><span class="ml-3 font-semibold">{{ round($recipe->reviews->avg('rating'), 2) }}</span>★</x-slot:avg_rating>
    @can('edit-recipe', $recipe)
    <x-slot:button>
        <a href="/recipes/{{ $recipe->id }}/edit" class="rounded-md bg-gray-800 px-5 py-2 text-sm font-regular text-gray-300 shadow-xs hover:bg-gray-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-700">Edit</a>
    </x-slot:button>
    @endcan
    <x-slot:tags>
        <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8">
            <h2><strong>Tags:</strong>
                @foreach ($recipe->recipe_tags as $rt)
                <em>{{ $rt->tag->name }} </em>
                @endforeach
            </h2>
        </div>
    </x-slot:tags>
    

    <div class="space-y-10">
        <div class="w-full h-80 overflow-hidden rounded-xl">
            <img src="{{ asset($recipe_img) }}" class="w-full h-full object-cover">
        </div>

        <div>
            <h2><strong>Ingredients:</strong></h2>
            <ul>
                @foreach ($recipe->recipe_ingredients as $ri)
                <li>
                    <p>{{ $ri->ingredient->name }} | {{ $ri->amount }} {{ $ri->ingredient->measurement }}</p>
                </li>           
                @endforeach
            </ul>
        </div>

        <div class="py-5">
            <h2><strong>Description:</strong></h2>
            {{ $recipe->description }}
        </div>


        <div class="pt-7 border-t border-gray-300">
            <h2 class="pt-5 pb-2"><strong>Reviews</strong></h2>
            <ul>
                @foreach ($recipe->reviews as $r)
                <div class="block border border-gray-200 rounded-lg py-1 px-3 overflow-hidden">
                    <li class="space-y-4">
                        <div> 
                            <h3>{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}  
                                @can('edit-review', $r)
                                <a href="/recipes/{{ $recipe->id }}/{{ $r->id }}" class="italic hover:underline hover:text-blue-500">edit</a> 
                                @endcan
                            </h3>
                            <h3>{{ $r->user->first_name }} {{ $r->user->last_name}} <em>{{ $r->created_at->format('d F Y H:i') }}</em></h3>
                        </div>
                        <div>
                            <h3 class="font-bold">{{ $r->title }}</h3>
                            <p>{{ $r->body }}</p>
                        </div>
                    </li>
                </div>
                <br>           
                @endforeach
            </ul>

            @if ($recipe->reviews->isEmpty())
            <p class="mb-5"><em>There are no reviews for this recipe yet</em></p>
            @endif
            @cannot('edit-recipe', $recipe)
                @auth<x-nav-link-dark href="/recipes/{{ $recipe->id }}/create-review" :active="request()->is('.reviews/create')">New review</x-nav-link-dark>@endauth
            @endcannot
        </div>
    </div>
</x-layout>

@vite('resources/js/review_form.js');
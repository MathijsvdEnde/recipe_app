<x-layout>
    <x-slot:title>Tasty - new review</x-slot:title>
    <x-slot:heading>New review</x-slot:heading>
    <x-review method="POST" action="/recipes/{{ $recipe->id }}/{{ $review->id }}" enctype="multipart/form-data" id="reviewForm"
        :rating="$review->rating" :title="$review->title" :body="$review->body" :recipe="$recipe" :review="$review" :edit="true">
        @method("PATCH")
    </x-review>
</x-layout>

@vite('resources/js/review_form.js');
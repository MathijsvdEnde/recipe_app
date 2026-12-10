<x-layout>
    <x-slot:title>Tasty - new review</x-slot:title>
    <x-slot:heading>New review</x-slot:heading>
    <x-review method="POST" action="/recipes/{{ $recipe->id }}/store-review" enctype="multipart/form-data" id="reviewForm"
        :recipe="$recipe"></x-review>
</x-layout>

@vite('resources/js/review_form.js');
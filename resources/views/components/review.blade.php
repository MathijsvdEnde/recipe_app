@props(['rating', 'title', 'body', 'recipe', 'review', 'edit' => false])

<form {{ $attributes }}>
    {{ $slot }}
    @csrf
    <div class="space-y-12 mt-10">
        <div class="border-t border-b border-gray-900/10 pb-12 pt-6">
            <h2 class="text-base/7 font-semibold text-gray-900">New review</h2>
            <p class="mt-1 text-sm/6 text-gray-600">This information will be displayed publicly so be careful what you share.</p>
            
            <div class="mt-5 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                <div class="sm:col-span-4">
                    <label for="rating" class="block text-sm/6 font-medium text-gray-900">Rating</label>
                    <div class="mt-2">
                        <input id="rating" name="rating" value={{ $rating ?? "0" }} class="rating hidden"></input>
                        <span class="flex flex-row-reverse justify-end">
                            <i data-value="5" class="star text-3xl text-gray-400 peer peer-hover:text-yellow-500 hover:cursor-pointer hover:text-yellow-500 pr-1">★</i>
                            <i data-value="4" class="star text-3xl text-gray-400 peer peer-hover:text-yellow-500 hover:cursor-pointer hover:text-yellow-500 pr-1">★</i>
                            <i data-value="3" class="star text-3xl text-gray-400 peer peer-hover:text-yellow-500 hover:cursor-pointer hover:text-yellow-500 pr-1">★</i>
                            <i data-value="2" class="star text-3xl text-gray-400 peer peer-hover:text-yellow-500 hover:cursor-pointer hover:text-yellow-500 pr-1">★</i>
                            <i data-value="1" class="star text-3xl text-gray-400 peer peer-hover:text-yellow-500 hover:cursor-pointer hover:text-yellow-500 pr-1">★</i>
                        </span>
                    </div>
                </div>

                <div class="sm:col-span-4">
                    <label for="title" class="block text-sm/6 font-medium text-gray-900">Title</label>
                    <div class="mt-2">
                        <input required id="title" type="text" name="title" value="{{ $title ?? '' }}" placeholder="Enter a title..." class="block w-96 rounded-md grow bg-white py-1.5 px-3 text-base text-gray-900 placeholder:text-gray-400 focus:outline-indigo-600 sm:text-sm/6" />
                    </div>
                </div>

                <div class="col-span-full">
                    <label for="review" class="block text-sm/6 font-medium text-gray-900">Review</label>
                    <div class="mt-2">
                        <textarea required id="review" name="review" rows="3" placeholder="Write a review..." class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
                        >{{ $body ?? "" }}</textarea>
                    </div>
                </div>

            </div>
        </div>

        @if ($edit)
        <div class="mt-6 flex justify-between">
            <div>
                <x-button form="delete-form" type="submit" class="bg-red-600 hover:bg-red-700">Delete</x-button>
            </div>
            <div class="mt-6 flex items-center justify-end gap-x-6">
                <a href="/recipes/{{ $recipe->id }}" type="reset" class="text-sm/6 font-semibold text-gray-900">Cancel</a>
                <x-button type="submit">Submit</x-button>
            </div>
        </div>   
        @endif

        @if (!$edit)
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/recipes/{{ $recipe->id }}" type="reset" class="text-sm/6 font-semibold text-gray-900">Cancel</a>
            <x-button type="submit">Submit</x-button>
        </div>
        @endif

    </div>
</form>

@if ($edit)
<form method="POST" action="/recipes/{{ $recipe->id }}/{{ $review->id }}" enctype="multipart/form-data" id="delete-form" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endif



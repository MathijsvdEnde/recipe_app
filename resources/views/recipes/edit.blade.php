<x-layout>
    <x-slot:title>Tasty - edit recipe</x-slot:title>
    <x-slot:heading>New recipe</x-slot:heading>

    <form method="POST" action="/recipes/{{ $recipe->id }}" enctype="multipart/form-data">
        @csrf
        @method("PATCH")
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-base/7 font-medium text-gray-900">Fill in the form below to update your recipe. Your updated recipe will appear on the site, once it is approved</h2>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    {{-- Title --}}
                    <div class="sm:col-span-4">
                        <label for="title" class="block text-sm/6 font-medium text-gray-900">Title</label>
                        <div class="mt-2">
                            <div class="flex items-center rounded-md bg-white">
                                <input required id="title" type="text" name="title" value="{{ $recipe->title }}" placeholder="Enter a title..." required class="block min-w-0 grow appearance-none rounded-md bg-white py-1.5 pr-8 pl-3 text-base text-gray-900 placeholder:text-gray-400 focus:outline-indigo-600 sm:text-sm/6" />
                            </div>
                        </div>
                        <x-error field='title'></x-error>
                    </div>

                    {{-- Ingredients --}}
                    <div class="ingredients sm:col-span-4">
                        <label for="ingredient" class="block text-sm/6 font-medium text-gray-900">Ingredients</label>
                        @foreach ($recipe_ingredients as $ri)
                        <div class="ingredient-row mt-2 mb-6 grid grid-cols-4">
                            <select required name="ingredients[]" class="select-ingredient col-start-1 row-start-1 w-5/6 appearance-none rounded-md bg-white py-1.5 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                                <option disabled selected>Select an ingredient</option>
                                @foreach ($ingredients as $i)
                                @if ($i->id == $ri->ingredient_id)
                                <option selected value="{{ $i->name }}" data-measurement="{{ $i->measurements }}">{{ $i->name }}</option>
                                @else
                                <option value="{{ $i->name }}" data-measurement="{{ $i->measurements }}">{{ $i->name }}</option>   
                                @endif
                                @endforeach
                            </select>

                            <input required type="number" name="amounts[]" value={{ $ri->amount }} class="col-start-2 row-start-1 w-5/6 appearance-none rounded-md bg-white py-1.5 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                            <input readonly type="text" name="measurements[]" value="" class="measurement-input col-start-3 row-start-1 w-5/6 appearance-none rounded-md bg-white py-1.5 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                            <button type="button" class="removeRow fa-solid fa-trash col-start-4 row-start-1 w-1/4 text-lg font-bold text-gray-600 shadow-xs hover:text-red-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"></button>
                        </div>
                        <x-error field='ingredient'></x-error>
                        <x-error field='amount'></x-error>
                        @endforeach

                        <div class="newRowPreview mt-6 grid grid-cols-4">
                            <select disabled id="" name="" class="col-start-1 row-start-1 w-5/6 appearance-none rounded-md bg-white opacity-50 py-1.5 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                            </select>
                            <input disabled id="" type="number" name="" placeholder="" class="col-start-2 row-start-1 w-5/6 appearance-none rounded-md bg-white opacity-50 py-1.5 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300" />
                            <input disabled id="" type="text" name="" placeholder="" class="col-start-3 row-start-1 w-5/6 appearance-none rounded-md bg-white opacity-50 py-1.5 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300" />
                            <button type="button" class="addRow col-start-4 row-start-1 w-1/4 rounded-md bg-indigo-600 text-lg font-bold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">+</button>
                        </div>
                    </div>

                    {{-- Preparation time --}}
                    <div class="sm:col-span-4 grid grid-cols-3">
                        <label for="preparation_time" class="block text-sm/6 font-medium text-gray-900">Preparation time</label>
                        <div class="mt-2 col-start-1 col-end-3 xl:col-end-2">
                            <div class="flex items-center rounded-md bg-white">
                                <input id="preparation_time" type="number" name="preparation_time" value="{{ $recipe->preparation_time }}" placeholder="Enter the preparation time..." class="block min-w-0 grow appearance-none rounded-md bg-white py-1.5 pr-8 pl-3 text-base text-gray-900 placeholder:text-gray-400 focus:outline-indigo-600 sm:text-sm/6" />
                            </div>
                        </div>
                        <x-error field='preparation_time'></x-error>
                    </div>

                    {{-- Tags --}}
                    <div class="sm:col-span-3">
                        <label for="tags" class="block text-sm/6 font-medium text-gray-900">Tags</label>
                        <x-multiselect_dropdown :table=$tags col_name="name">Select 1 or more tags</x-multiselect_dropdown>
                        <x-error field='tag'></x-error>
                    </div>

                    {{-- Description --}}
                    <div class="col-span-full">
                        <label for="description" class="block text-sm/6 font-medium text-gray-900">Description</label>
                        <div class="mt-2">
                            <textarea id="description" name="description" placeholder="Add a description for your recipe..." rows="3" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">{{ $recipe->description }}</textarea>
                        </div>
                        <x-error field='description'></x-error>
                    </div>

                    {{-- Recipe image --}}
                    <div class="col-span-full">
                        <label for="recipe_image" class="block text-sm/6 font-medium text-gray-900">Recipe image</label>
                        <div class="mt-2 flex justify-center rounded-lg border border-dashed border-gray-900/25 px-6 py-10">
                            <div class="text-center">
                                <svg viewBox="0 0 24 24" fill="currentColor" data-slot="icon" aria-hidden="true" class="mx-auto size-12 text-gray-300">
                                    <path d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" fill-rule="evenodd" />
                                </svg>
                                <div class="mt-4 flex text-sm/6 text-gray-600">
                                    <label for="recipe_image" class="relative cursor-pointer rounded-md bg-transparent font-semibold text-indigo-600 focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-indigo-600 hover:text-indigo-500">
                                    <span>Upload a file</span>
                                    <input id="recipe_image" type="file" name="recipe_image" value={{ asset($recipe_img) }} class="sr-only" />
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs/5 text-gray-600">PNG, JPG up to 2MB</p>
                            </div>
                        </div>
                        <x-error field='recipe_image'></x-error>
                    </div>

                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-between">
            <div>
                <x-button form="delete-form" type="submit" class="bg-red-600 hover:bg-red-700">Delete</x-button>
            </div>
            <div class="flex items-center justify-end gap-x-6">
                <a href="/recipes/{{ $recipe->id }}" type="reset" class="text-sm/6 font-semibold text-gray-900">Cancel</a>
                <x-button type="submit">Submit</x-button>
            </div>
        </div>
    </form>

    <form method="POST" action="/recipes/{{ $recipe->id }}" enctype="multipart/form-data" id="delete-form" class="hidden">
        @csrf
        @method('DELETE')
    </form>

</x-layout>

@vite('resources/js/recipe_form.js');

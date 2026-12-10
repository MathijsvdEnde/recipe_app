@props(['table', 'col_name'])

<div class="rounded-md py-1.5 pr-8 pl-3 bg-white mt-2 w-5/6 relative">
    <button type="button" id="dropdownButton" class="w-full appearance-none rounded-md bg-white pr-1.5 pl-0 text-left text-base text-gray-400 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6 relative">
        {{ $slot }}</button>
    <ul id="dropdownList" class="mt-2 w-full left-0 rounded-md bg-white py-1 text-sm text-gray-900 shadow-lg ring-1 ring-black/20 outline-gray-400 outline-1 -outline-offset-1 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 hidden max-h-60 overflow-auto absolute">
        @foreach ($table as $t)
        <li class="mx-1 p-2 hover:bg-gray-200 rounded-md flex items-center">
            <input id={{ $t[$col_name] }} type="checkbox" name="tags[]" value={{ $t[$col_name] }} class="mr-2">
            {{ $t[$col_name] }}
        </li>  
        @endforeach
    </ul>
</div>



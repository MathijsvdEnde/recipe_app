@props(['active' => false])

<a {{ $attributes }} class="{{ $active ? 'bg-gray-800 text-gray-200' : 'text-gray-300 bg-gray-900 hover:bg-gray-800 hover:text-gray-200'}} 
rounded-md px-3 py-2 text-sm font-medium" aria-current= $active ? 'page' : 'false'> {{ $slot }} </a>
   
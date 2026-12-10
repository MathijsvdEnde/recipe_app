<x-layout>
    <x-slot:title>Tasty - recipes</x-slot:title>
    <x-slot:heading>Recipes</x-slot:heading>

    <div class="space-y-8">
        @foreach ($recipes as $r)
        <div class="block px-4 py-6 border border-gray-200 rounded-lg">
            <h3><a href="/recipes/{{ $r['id'] }}" class="hover:underline hover:text-blue-500 text-md font-medium">
                <strong>{{ $r['title'] }}</strong></a> | preparation time: {{ $r['preparation_time'] }} minutes | 
                <em>posted by: {{ $r->user['first_name'] }} {{ $r->user['last_name'] }}</em></h3>   
        </div>     
        @endforeach
        {{ $recipes->links() }}
    </div>
</x-layout>
<x-layout>
    <x-slot:title>Tasty - home</x-slot:title>
    <x-slot:heading>
        @guest Welcome, guest @endguest
        @auth Welcome, {{ $user->first_name }} @endauth
    </x-slot:heading>
    
    <div class="bg-white py-24 rounded-xl sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="mx-auto max-w-2xl lg:text-center">
                <h2 class="text-base/7 font-semibold text-indigo-600">Welcome to Tasty</h2>
                <p class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-5xl lg:text-balance">Find your favorite recipes or upload your own</p>
                <p class="mt-6 text-lg/8 text-gray-700">Quis tellus eget adipiscing convallis sit sit eget aliquet quis. Suspendisse eget egestas a elementum pulvinar et feugiat blandit at. In mi viverra elit nunc.</p>
            </div>

            <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-4xl">
                <div class="carousel relative w-full" data-carousel>
                    
                    <!-- Carousel wrapper -->
                    <div class="relative overflow-hidden h-56 rounded-base md:h-96" data-slides>
                        @foreach ($recipes as $index => $recipe)
                        @if ($index == 0) 
                            <div class="slide transition-opacity duration-200 delay-200 ease-in" data-active>
                                <img src="{{ $recipe->image_path }}" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
                            </div> 
                        @else 
                            <div class="slide transition-opacity duration-200 delay-0 ease-in opacity-0">
                                <img src="{{ $recipe->image_path }}" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
                            </div>    
                        @endif
                        @endforeach
                    </div>

                    <!-- Slider controls -->
                    <button type="button" data-carousel-button="prev" class="carousel-button prev absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-base bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                            <svg class="w-5 h-5 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"/></svg>
                            <span class="sr-only">Previous</span>
                        </span>
                    </button>

                    <button type="button" data-carousel-button="next" class="carousel-button next absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-base bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                            <svg class="w-5 h-5 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                            <span class="sr-only">Next</span>
                        </span>
                    </button>

                </div>
            </div>

        </div>
    </div>

</x-layout>

@vite('resources/js/carousel.js');

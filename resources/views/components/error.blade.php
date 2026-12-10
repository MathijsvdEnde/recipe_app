@props(['field'])

<div class="mt-2">
    @error($field) <p class="text-sm text-red-500 italic">{{ $message }}</p> @enderror
</div>
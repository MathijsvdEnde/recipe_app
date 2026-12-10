<x-layout>
    <x-slot:title>Reset password</x-slot:title>
    <x-slot:heading>Reset password</x-slot:heading>
    <div class="flex justify-center mt-5">
        <div class="flex min-h-full flex-col justify-center items-center px-2 py-4 lg:px-4 shadow w-1/2 rounded-md">
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Reset your password</h2>
            </div>

            <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
                <form action="/auth/reset-password" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <x-form-label for="email">Email address</x-form-label>
                        <div class="mt-2">
                            <x-form-input id="email" type="email" name="email" :value="old('email')" class="block w-full"></x-form-input>
                        </div> 
                        <x-error field='email'></x-error>
                    </div>

                    <div>
                        <x-button-large type="submit">Send link&ensp;➦</x-button-large>
                    </div>
                </form>

            </div>
        </div>
    </div>

</x-layout>
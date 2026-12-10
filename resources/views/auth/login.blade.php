<x-layout>
    <x-slot:title>Login</x-slot:title>
    <x-slot:heading>Login</x-slot:heading>
    <div class="flex justify-center mt-5">
        <div class="flex min-h-full flex-col justify-center items-center px-2 py-4 lg:px-4 shadow w-1/2 rounded-md">
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Sign in to your account</h2>
            </div>

            <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
                <form action="/auth/login" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <x-form-label for="email">Email address</x-form-label>
                        <div class="mt-2">
                            <x-form-input id="email" type="email" name="email" :value="old('email')" class="block w-full"></x-form-input>
                        </div> 
                        <x-error field='email'></x-error>
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <x-form-label for="password">Password</x-form-label>
                            <div class="text-sm">
                                <a href="/auth/reset-password" class="font-semibold text-indigo-600 hover:text-indigo-500">Forgot password?</a>
                            </div>
                        </div>
                        <div class="mt-2">
                            <x-form-input id="password" type="password" name="password" class="block w-full"></x-form-input>
                        </div>
                        <x-error field='password'></x-error>
                    </div>

                    <div>
                        <x-button-large type="submit">Log in&ensp;➦</x-button-large>
                    </div>
                </form>

                <p class="mt-10 text-center text-sm/6 text-gray-500">
                    Not a member yet?
                    <a href="/auth/register" class="font-semibold text-indigo-600 hover:text-indigo-500">Create an account</a>
                </p>
            </div>
        </div>
    </div>

</x-layout>
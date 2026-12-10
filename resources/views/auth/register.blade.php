<x-layout>
    <x-slot:title>Register</x-slot:title>
    <x-slot:heading>Register</x-slot:heading>
    <div class="flex justify-center mt-5">
        <div class="flex min-h-full flex-col justify-center px-6 py-6 lg:px-8 shadow w-1/2 rounded-md">
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Create an account</h2>
            </div>

            <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
                <form action="/auth/register" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <x-form-label for="email">First name</x-form-label>
                        <div class="mt-2">
                            <x-form-input id="first_name" type="text" name="first_name" required class="block w-full"></x-form-input>
                        </div>
                        <x-error field='first name'></x-error>
                    </div>

                    <div>
                        <x-form-label for="email">Last name</x-form-label>
                        <div class="mt-2">
                            <x-form-input id="last_name" type="text" name="last_name" required class="block w-full"></x-form-input>
                        </div>
                        <x-error field='last name'></x-error>
                    </div>

                    <div>
                        <x-form-label for="email">Email address</x-form-label>
                        <div class="mt-2">
                            <x-form-input id="email" type="email" name="email" required class="block w-full"></x-form-input>
                        </div>
                        <x-error field='email'></x-error>
                    </div>

                    <div>
                        <x-form-label for="password">Password</x-form-label>
                        <div class="mt-2">
                            <x-form-input id="password" type="password" name="password" required class="block w-full"></x-form-input>
                        </div>
                        <x-error field='password'></x-error>
                    </div>

                    <div>
                        <x-form-label for="password_confirmation">Repeat password</x-form-label>
                        <div class="mt-2">
                            <x-form-input id="password_confirmation" type="password" name="password_confirmation" required class="block w-full"></x-form-input>
                        </div>
                        <x-error field='Confirm password'></x-error>
                    </div>

                    <div>
                        <x-button-large type="submit">Create an account&ensp;➦</x-button-large>
                    </div>
                </form>

                <p class="mt-10 text-center text-sm/6 text-gray-500">
                    Already a member?
                    <a href="/auth/login" class="font-semibold text-indigo-600 hover:text-indigo-500">Log in</a>
                </p>
            </div>
        </div>
    <div>

</x-layout>
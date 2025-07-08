<x-layout>

    <div class="flex items-center justify-center min-h-[calc(100vh-64px)] py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full p-8 bg-white rounded-xl shadow-lg border border-gray-200">
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-extrabold text-gray-900">
                    Sign In to Your Account
                </h2>
                <p class="mt-2 text-base text-gray-600">
                    Welcome back! Please enter your credentials.
                </p>
            </div>

            <form method="POST" action="/login">
                @csrf
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 gap-y-6">

                        {{-- Email Field --}}
                        <x-form-field>
                            <x-form-label for="email">Email</x-form-label>
                            <div class="mt-1">
                                <x-form-input 
                                    type="email" 
                                    name="email" 
                                    id="email" 
                                    :value="old('email')" 
                                    placeholder="john.doe@example.com" 
                                    required 
                                />
                                <x-form-error name="email" />
                            </div>
                        </x-form-field>

                        {{-- Password Field --}}
                        <x-form-field>
                            <x-form-label for="password">Password</x-form-label>
                            <div class="mt-1">
                                <x-form-input 
                                    type="password" 
                                    name="password" 
                                    id="password" 
                                    required 
                                />
                                <x-form-error name="password" />
                            </div>
                        </x-form-field>

                        {{-- General Form Errors (if any) --}}
                        <x-form-error name="errors" />

                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-x-6">
                    <a href="/" class="text-sm font-semibold text-gray-600 hover:text-gray-900 transition duration-150 ease-in-out">Cancel</a>
                    <button 
                        type="submit" 
                        class="inline-flex justify-center py-3 px-6 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-gradient-to-r from-purple-600 to-indigo-500 hover:from-purple-700 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-150 ease-in-out transform hover:scale-105"
                    >
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
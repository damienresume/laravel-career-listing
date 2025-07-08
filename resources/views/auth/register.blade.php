<x-layout>

    <div class="flex items-center justify-center min-h-[calc(100vh-64px)] py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-lg w-full p-8 bg-white rounded-xl shadow-lg border border-gray-200">
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-extrabold text-gray-900">
                    Create Your Account
                </h2>
                <p class="mt-2 text-base text-gray-600">
                    Join our community to explore exciting career opportunities.
                </p>
            </div>

            <form method="POST" action="/register">
                @csrf
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 gap-y-6">
                        {{-- First Name Field --}}
                        <x-form-field>
                            <x-form-label for="first_name">First Name</x-form-label>
                            <div class="mt-1">
                                <x-form-input 
                                    type="text" 
                                    name="first_name" 
                                    id="first_name" 
                                    :value="old('first_name')" 
                                    placeholder="John" 
                                    required 
                                />
                                <x-form-error name="first_name" />
                            </div>
                        </x-form-field>

                        {{-- Last Name Field --}}
                        <x-form-field>
                            <x-form-label for="last_name">Last Name</x-form-label>
                            <div class="mt-1">
                                <x-form-input 
                                    type="text" 
                                    name="last_name" 
                                    id="last_name" 
                                    :value="old('last_name')" 
                                    placeholder="Doe" 
                                    required 
                                />
                                <x-form-error name="last_name" />
                            </div>
                        </x-form-field>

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

                        {{-- Confirm Password Field --}}
                        <x-form-field>
                            <x-form-label for="password_confirmation">Confirm Password</x-form-label>
                            <div class="mt-1">
                                <x-form-input 
                                    type="password" 
                                    name="password_confirmation" 
                                    id="password_confirmation" 
                                    required 
                                />
                                <x-form-error name="password_confirmation" />
                            </div>
                        </x-form-field>

                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-x-6">
                    <a href="/" class="text-sm font-semibold text-gray-600 hover:text-gray-900 transition duration-150 ease-in-out">Cancel</a>
                    <button 
                        type="submit" 
                        class="inline-flex justify-center py-3 px-6 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-gradient-to-r from-purple-600 to-indigo-500 hover:from-purple-700 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-150 ease-in-out transform hover:scale-105"
                    >
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
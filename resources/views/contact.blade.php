<x-layout>
    <x-slot:heading>
        Connect With Our Team
    </x-slot:heading>

    <div class="min-h-screen bg-gray-50 py-12">
        <div class="flex items-center justify-center min-h-full">
            <div class="mx-auto w-full max-w-2xl p-8 bg-white rounded-xl shadow-xl border border-gray-100">
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-extrabold text-gray-900">
                    Let's Discuss Your Hiring Needs
                </h2>
                <p class="mt-2 text-base text-gray-600">
                    Ready to transform your recruitment process? Get in touch with our team to explore how we can help you find the perfect candidates.
                </p>
            </div>

            {{-- IMPORTANT: Update the action to your actual contact form submission route --}}
            <form method="POST" action="#"> 
                @csrf
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 gap-y-6">

                        {{-- Name Field --}}
                        <x-form-field>
                            <x-form-label for="name">Name</x-form-label>
                            <div class="mt-1">
                                <x-form-input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    :value="old('name')" 
                                    placeholder="Your Full Name" 
                                    required 
                                />
                                <x-form-error name="name" />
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
                                    placeholder="you@example.com" 
                                    required 
                                />
                                <x-form-error name="email" />
                            </div>
                        </x-form-field>

                        {{-- Message Field --}}
                        <x-form-field>
                            <x-form-label for="message">Message</x-form-label>
                            <div class="mt-1">
                                <textarea 
                                    name="message" 
                                    id="message" 
                                    rows="5" 
                                    required 
                                    class="block w-full px-4 py-3 rounded-lg border border-gray-200 text-gray-900 placeholder:text-gray-400 bg-white shadow-sm transition duration-200 ease-in-out focus:border-purple-400 focus:ring-4 focus:ring-purple-100 focus:outline-none hover:border-gray-300" 
                                    placeholder="Enter your message here..."
                                >{{ old('message') }}</textarea>
                                <x-form-error name="message" />
                            </div>
                        </x-form-field>

                    </div>
                </div>

                <div class="mt-8">
                    <button 
                        type="submit" 
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-gradient-to-r from-purple-600 to-indigo-500 hover:from-purple-700 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-150 ease-in-out transform hover:scale-105"
                    >
                        Send Message
                    </button>
                </div>
            </form>   
            </div>
        </div>
    </div>
</x-layout>

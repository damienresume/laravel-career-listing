<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-100">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Career Board</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="h-full">
        <div class="min-h-full">
            <nav class="bg-gradient-to-r from-purple-600 to-indigo-500">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <div class="flex items-center">
                            <div class="shrink-0">
                                <img class="size-10 rounded-full" src="{{ asset('storage/logo.jpeg') }}" alt="My Company" />
                            </div>
                            <div class="hidden md:block">
                                <div class="ml-10 flex items-baseline space-x-4">
                                @auth
                                    <x-nav-link href="/dashboard" :active="request()->is('/dashboard')">Dashboard</x-nav-link>
                                    <x-nav-link href="/careers" :active="request()->is('careers')">Careers</x-nav-link>
                                @endauth
                                @guest
                                    <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                                    <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
                                @endguest
                                    <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>                                
                                </div>
                            </div>
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-4 flex items-center md:ml-6">
                                @guest
                                <x-nav-link href="/login" :active="request()->is('login')">Login</x-nav-link>
                                <x-nav-link href="/register" :active="request()->is('register')">Register</x-nav-link>
                                @endguest
                                @auth
                                <button type="button" class="relative rounded-full bg-white bg-opacity-10 p-1 text-indigo-100 hover:bg-white hover:bg-opacity-20 hover:text-white transition duration-150 ease-in-out focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 focus:outline-hidden">
                                    <span class="absolute -inset-1.5"></span>
                                    <span class="sr-only">View notifications</span>
                                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                                    </svg>
                                </button>
                                <!-- Profile dropdown -->
                                <div class="relative ml-3">
                                    <div>
                                        <button type="button" class="relative flex max-w-xs items-center rounded-full bg-white bg-opacity-10 text-sm hover:bg-white hover:bg-opacity-20 transition duration-150 ease-in-out focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 focus:outline-hidden" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                            <span class="absolute -inset-1.5"></span>
                                            <span class="sr-only">Open user menu</span>
                                            <img class="size-10 rounded-full" src="{{ asset('storage/default.jpg') }}" alt="Cyborg" />
                                        </button>
                                    </div>
                                </div>
                                <form method="POST" action="/logout" class="ml-3">
                                    @csrf
                                    <x-form-button>Log Out</x-form-button>
                                </form>
                                @endauth
                            </div>
                        </div>
                        <div class="-mr-2 flex md:hidden">
                            <!-- Mobile menu button -->
                                <button type="button" class="relative inline-flex items-center justify-center rounded-md bg-white bg-opacity-10 p-2 text-indigo-100 hover:bg-white hover:bg-opacity-20 hover:text-white transition duration-150 ease-in-out focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 focus:outline-hidden" aria-controls="mobile-menu" aria-expanded="false">
                                <span class="absolute -inset-0.5"></span>
                                <span class="sr-only">Open main menu</span>
                                <!-- Menu open: "hidden", Menu closed: "block" -->
                                <svg class="block size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                </svg>
                                <!-- Menu open: "block", Menu closed: "hidden" -->
                                <svg class="hidden size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Mobile menu, show/hide based on menu state. -->
                <div class="md:hidden" id="mobile-menu">
                    <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
                        <!-- Current: "bg-white bg-opacity-20 text-white", Default: "text-indigo-100 hover:bg-white hover:bg-opacity-10" -->
                        <a href="/" class="block rounded-md bg-white bg-opacity-20 px-3 py-2 text-base font-medium text-white transition duration-150 ease-in-out" aria-current="page">Dashboard</a>
                        <a href="/careers" class="block rounded-md px-3 py-2 text-base font-medium text-indigo-100 hover:bg-white hover:bg-opacity-10 hover:text-white transition duration-150 ease-in-out">Careers</a>
                        <a href="/contact" class="block rounded-md px-3 py-2 text-base font-medium text-indigo-100 hover:bg-white hover:bg-opacity-10 hover:text-white transition duration-150 ease-in-out">Contact</a>
                    </div>
                    <div class="border-t border-purple-400 border-opacity-25 pt-4 pb-3">
                        <div class="flex items-center px-5">
                            <div class="shrink-0">
                                <img class="size-10 rounded-full" src="{{ asset('storage/cyborg.jpeg') }}" alt="Cyborg" />
                            </div>
                            <div class="ml-3">
                                <div class="text-base/5 font-medium text-white">John Doe</div>
                                <div class="text-sm font-medium text-indigo-200">john@example.com</div>
                            </div>
                            <button type="button" class="relative ml-auto shrink-0 rounded-full bg-white bg-opacity-10 p-1 text-indigo-100 hover:bg-white hover:bg-opacity-20 hover:text-white transition duration-150 ease-in-out focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 focus:outline-hidden">
                                <span class="absolute -inset-1.5"></span>
                                <span class="sr-only">View notifications</span>
                                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </nav>
            @if(isset($heading))
            <header class="bg-gradient-to-r from-purple-600 to-indigo-600 shadow-lg">
                <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <div class="mb-4 sm:mb-0">
                            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                                {{ $heading }}
                            </h1>
                            <div class="mt-2 h-1 w-20 bg-white bg-opacity-30 rounded-full"></div>
                        </div>
                        @auth
                        @unless(request()->is('careers/create'))
                        <div class="flex-shrink-0">
                            <a href="/careers/create" class="inline-flex items-center px-6 py-3 border border-white border-opacity-20 text-base font-medium rounded-lg text-white bg-white bg-opacity-10 hover:bg-opacity-20 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <svg class="-ml-1 mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Post Job
                            </a>
                        </div>
                        @endunless
                        @endauth
                    </div>
                </div>
            </header>
            @endif

            <main>
                <div class="mx-auto">
                    {{ $slot }}
                </div>
            </main>

</html>

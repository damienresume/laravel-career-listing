<x-layout>
    <!-- Hero Section with Full Width -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-500 w-full">
        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center py-16">
                <div class="space-y-8">
                    <h1 class="text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                        Empower Your 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500">
                            Recruitment
                        </span>
                    </h1>
                    <p class="text-xl text-indigo-100">
                        Connect with top talent, streamline your hiring process, and find the perfect candidates for your team.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="/careers/create" class="inline-flex justify-center items-center px-8 py-4 border border-transparent text-lg font-medium rounded-lg text-white bg-gradient-to-r from-purple-600 to-indigo-500 hover:from-purple-700 hover:to-indigo-600 shadow-lg hover:shadow-xl transition-all duration-200">
                            Post a Job
                            <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </a>
                        <a href="/contact" class="inline-flex justify-center items-center px-8 py-4 border-2 border-purple-200 text-lg font-medium rounded-lg text-white hover:bg-white hover:text-purple-800 transition-all duration-200">
                            Contact Us
                            <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="hidden lg:block">
                    <img src="{{ asset('storage/job-search.jpeg') }}" alt="Job Search" class="w-full h-auto rounded">
                </div>
            </div>
        </div>
    </div>

    <!-- Hiring Categories Section -->
    <div class="bg-gray-50 w-full py-16">
        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Popular Hiring Categories</h2>
                <p class="mt-4 text-xl text-gray-600">Find qualified candidates across trending industries</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach(['Technology', 'Healthcare', 'Finance', 'Marketing', 'Education', 'Engineering', 'Design', 'Sales'] as $category)
                <a href="/careers/create" class="group">
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-shadow duration-300">
                        <h3 class="text-xl font-semibold text-gray-900 group-hover:text-purple-600">{{ $category }}</h3>
                        <p class="mt-2 text-gray-600">Post {{ $category }} Roles</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Job Postings Section -->
    <div class="bg-white w-full py-16">
        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Recent Job Postings</h2>
                <a href="/careers" class="text-purple-600 hover:text-purple-800 font-semibold">View All Postings →</a>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Featured Job Cards -->
                @foreach($careers as $career)
                <div class="bg-white rounded-xl border border-gray-200 p-6 hover:border-blue-500 transition-colors duration-300">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-gray-900">{{ $career->title }}</h3>
                            <p class="text-gray-600 mt-2">{{ $career->employer->name }}</p>
                            <div class="flex items-center mt-4 space-x-4">
                                <span class="flex items-center text-gray-500">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $career->location }}
                                </span>
                                <span class="flex items-center text-gray-500">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $career->employment_type }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center justify-between">
                        <span class="text-purple-600 font-semibold">{{ $career->salary }}</span>
                        <a href="/careers/{{ $career->id }}" class="inline-flex items-center px-4 py-2 border border-purple-600 text-sm font-medium rounded-lg text-purple-600 hover:bg-purple-600 hover:text-white transition-colors duration-200">
                            View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Why Choose Us Section -->
    <div class="bg-gray-50 w-full py-16">
        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Why Choose Our Platform</h2>
                <p class="mt-4 text-xl text-gray-600">The smartest way to find and hire exceptional talent</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="text-center">
                    <div class="bg-blue-100 rounded-full p-4 w-16 h-16 mx-auto mb-6">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Quick Posting</h3>
                    <p class="mt-2 text-gray-600">Post jobs and reach candidates instantly</p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center">
                    <div class="bg-green-100 rounded-full p-4 w-16 h-16 mx-auto mb-6">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Quality Candidates</h3>
                    <p class="mt-2 text-gray-600">All candidates are pre-screened and verified</p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center">
                    <div class="bg-purple-100 rounded-full p-4 w-16 h-16 mx-auto mb-6">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Real-time Applications</h3>
                    <p class="mt-2 text-gray-600">Get notified instantly when candidates apply</p>
                </div>

                <!-- Feature 4 -->
                <div class="text-center">
                    <div class="bg-orange-100 rounded-full p-4 w-16 h-16 mx-auto mb-6">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Hiring Support</h3>
                    <p class="mt-2 text-gray-600">Get expert guidance throughout the hiring process</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 w-full py-16">
        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-white">Ready to Transform Your Hiring Process?</h2>
                <p class="mt-4 text-xl text-blue-100">Join thousands of companies who've found exceptional talent through our platform</p>
                <div class="mt-8">
                    <a href="/careers/create" class="inline-flex items-center px-8 py-4 border border-transparent text-lg font-medium rounded-lg text-blue-900 bg-white hover:bg-blue-50 transition-colors duration-200">
                        Post Your First Job
                        <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
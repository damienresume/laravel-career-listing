<x-layout>
    <x-slot:heading>
        Active Job Postings
    </x-slot:heading>

    <div class="space-y-6 mt-">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 mt-8 ml-8 mr-8">
            <div class="bg-gradient-to-r from-purple-500 to-indigo-500 p-6 rounded-lg text-white">
                <h3 class="text-lg font-semibold">Total Listings</h3>
                <p class="text-3xl font-bold">{{ $careers->total() }}</p>
            </div>
            <div class="bg-gradient-to-r from-indigo-500 to-blue-500 p-6 rounded-lg text-white">
                <h3 class="text-lg font-semibold">Active Today</h3>
                <p class="text-3xl font-bold">{{ $careers->count() }}</p>
            </div>
            <div class="bg-gradient-to-r from-blue-500 to-teal-500 p-6 rounded-lg text-white">
                <h3 class="text-lg font-semibold">Applications</h3>
                <p class="text-3xl font-bold">247</p>
            </div>
        </div>

        <!-- Job Listings -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">Current Job Listings</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($careers as $career)
                    <a href="/careers/{{ $career['id'] }}" class="block px-6 py-4 hover:bg-gray-50 transition duration-150 ease-in-out">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-r from-purple-500 to-indigo-500 flex items-center justify-center">
                                        <span class="text-white font-semibold text-sm">{{ substr($career->employer->name, 0, 2) }}</span>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $career['title'] }}</h3>
                                        <p class="text-sm text-gray-600">{{ $career->employer->name }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-semibold text-purple-600">{{ $career['salary'] }}</p>
                                <p class="text-sm text-gray-500">Posted {{ $career->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $careers->links() }}
        </div>
    </div>
</x-layout>
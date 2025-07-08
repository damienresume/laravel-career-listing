<x-layout>
    <x-slot:heading>
        Create Job Posting
    </x-slot:heading>

    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden">
                <!-- Header Section -->
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-8 py-6">
                    <h2 class="text-2xl font-bold text-white">Create a New Job Listing</h2>
                    <p class="mt-2 text-purple-100">Attract top talent by creating a compelling job posting. All information will be visible to potential candidates.</p>
                </div>

                <!-- Form Section -->
                <form method="POST" action="/careers" class="p-8">
                    @csrf
                    
                    <div class="space-y-8">
                        <!-- Basic Information Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                                </svg>
                                Basic Information
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <x-form-field>
                                    <x-form-label for="title">Job Title</x-form-label>
                                    <div class="mt-2">
                                        <x-form-input 
                                            name="title" 
                                            id="title" 
                                            :value="old('title')" 
                                            placeholder="e.g. Senior Software Engineer" 
                                            required 
                                        />
                                        <x-form-error name="title" />
                                    </div>
                                </x-form-field>

                                <x-form-field>
                                    <x-form-label for="salary">Salary Range</x-form-label>
                                    <div class="mt-2">
                                        <x-form-input 
                                            name="salary" 
                                            id="salary" 
                                            :value="old('salary')" 
                                            placeholder="e.g. $95,000 - $120,000" 
                                            required 
                                        />
                                        <x-form-error name="salary" />
                                    </div>
                                </x-form-field>
                            </div>
                        </div>

                        <!-- Job Details Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Job Details
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <x-form-field>
                                    <x-form-label for="location">Location</x-form-label>
                                    <div class="mt-2">
                                        <x-form-input 
                                            name="location" 
                                            id="location" 
                                            :value="old('location')" 
                                            placeholder="e.g. New York, NY" 
                                            required 
                                        />
                                        <x-form-error name="location" />
                                    </div>
                                </x-form-field>

                                <x-form-field>
                                    <x-form-label for="work_arrangement">Work Arrangement</x-form-label>
                                    <div class="mt-2">
                                        <select 
                                            name="work_arrangement" 
                                            id="work_arrangement" 
                                            class="block w-full px-4 py-3 rounded-lg border border-gray-200 text-gray-900 bg-white shadow-sm transition duration-200 ease-in-out focus:border-purple-400 focus:ring-4 focus:ring-purple-100 focus:outline-none hover:border-gray-300"
                                            required
                                        >
                                            <option value="">Select work arrangement</option>
                                            <option value="Remote" {{ old('work_arrangement') == 'Remote' ? 'selected' : '' }}>Remote</option>
                                            <option value="On-site" {{ old('work_arrangement') == 'On-site' ? 'selected' : '' }}>On-site</option>
                                            <option value="Hybrid" {{ old('work_arrangement') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                                        </select>
                                        <x-form-error name="work_arrangement" />
                                    </div>
                                </x-form-field>

                                <x-form-field>
                                    <x-form-label for="employment_type">Employment Type</x-form-label>
                                    <div class="mt-2">
                                        <select 
                                            name="employment_type" 
                                            id="employment_type" 
                                            class="block w-full px-4 py-3 rounded-lg border border-gray-200 text-gray-900 bg-white shadow-sm transition duration-200 ease-in-out focus:border-purple-400 focus:ring-4 focus:ring-purple-100 focus:outline-none hover:border-gray-300"
                                            required
                                        >
                                            <option value="">Select employment type</option>
                                            <option value="Full-time" {{ old('employment_type') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                                            <option value="Part-time" {{ old('employment_type') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                                            <option value="Contract" {{ old('employment_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                                        </select>
                                        <x-form-error name="employment_type" />
                                    </div>
                                </x-form-field>

                                <x-form-field>
                                    <x-form-label for="featured">Featured Listing</x-form-label>
                                    <div class="mt-2">
                                        <div class="flex items-center">
                                            <input 
                                                type="checkbox" 
                                                name="featured" 
                                                id="featured" 
                                                value="1" 
                                                {{ old('featured') ? 'checked' : '' }}
                                                class="h-4 w-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                            >
                                            <label for="featured" class="ml-3 text-sm text-gray-700">
                                                Promote this job posting
                                            </label>
                                        </div>
                                        <x-form-error name="featured" />
                                    </div>
                                </x-form-field>
                            </div>
                        </div>

                        <!-- Description Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                                </svg>
                                Job Description
                            </h3>
                            
                            <div class="space-y-6">
                                <x-form-field>
                                    <x-form-label for="job_description">Job Description</x-form-label>
                                    <div class="mt-2">
                                        <textarea 
                                            name="job_description" 
                                            id="job_description" 
                                            rows="6" 
                                            class="block w-full px-4 py-3 rounded-lg border border-gray-200 text-gray-900 placeholder:text-gray-400 bg-white shadow-sm transition duration-200 ease-in-out focus:border-purple-400 focus:ring-4 focus:ring-purple-100 focus:outline-none hover:border-gray-300" 
                                            placeholder="Describe the role, responsibilities, and what makes this opportunity exciting..."
                                            required
                                        >{{ old('job_description') }}</textarea>
                                        <x-form-error name="job_description" />
                                    </div>
                                </x-form-field>

                                <x-form-field>
                                    <x-form-label for="qualifications">Required Qualifications</x-form-label>
                                    <div class="mt-2">
                                        <textarea 
                                            name="qualifications" 
                                            id="qualifications" 
                                            rows="4" 
                                            class="block w-full px-4 py-3 rounded-lg border border-gray-200 text-gray-900 placeholder:text-gray-400 bg-white shadow-sm transition duration-200 ease-in-out focus:border-purple-400 focus:ring-4 focus:ring-purple-100 focus:outline-none hover:border-gray-300" 
                                            placeholder="List the essential skills, experience, and qualifications needed for this role..."
                                        >{{ old('qualifications') }}</textarea>
                                        <x-form-error name="qualifications" />
                                    </div>
                                </x-form-field>

                                <x-form-field>
                                    <x-form-label for="url">Application URL</x-form-label>
                                    <div class="mt-2">
                                        <x-form-input 
                                            name="url" 
                                            id="url" 
                                            type="url" 
                                            :value="old('url')" 
                                            placeholder="e.g. https://company.com/apply" 
                                        />
                                        <x-form-error name="url" />
                                        <p class="mt-1 text-sm text-gray-500">External application link (if candidates should apply elsewhere)</p>
                                    </div>
                                </x-form-field>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-10 pt-6 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row gap-4 sm:justify-end">
                            <a href="/careers" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                Cancel
                            </a>
                            <x-form-button class="inline-flex items-center justify-center px-8 py-3">
                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Create Job Posting
                            </x-form-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>

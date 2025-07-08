<x-layout>

    <!-- Hero Section -->
    <section class="-mt-8 pb-8 bg-gradient-to-r from-purple-600 to-indigo-500 rounded-lg shadow-xl">
        <div class="max-w-7xl mx-auto px-4 py-16 text-center">
            <h2 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                Welcome to Your Recruitment Hub
            </h2>
            <p class="mt-6 max-w-3xl mx-auto text-xl text-indigo-100">
                Streamline your hiring process with powerful tools and data-driven insights to find exceptional talent faster.
            </p>
            <div class="mt-10">
                <a href="/careers/create" class="inline-flex items-center px-8 py-4 border border-transparent text-lg font-medium rounded-lg text-indigo-600 bg-white hover:bg-indigo-50 transition-colors duration-200 shadow-lg hover:shadow-xl">
                    Create New Position
                    <svg class="ml-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Actions Section -->
    <section class="mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <x-dashboard-action-card 
                    title="Post New Job" 
                    description="Create and publish job listings" 
                    href="/careers/create"
                    icon="plus"
                    color="purple"
                />
                <x-dashboard-action-card 
                    title="View Applications" 
                    description="Review candidate applications" 
                    href="/applications"
                    icon="users"
                    color="blue"
                />
                <x-dashboard-action-card 
                    title="Analytics" 
                    description="Track hiring performance" 
                    href="/analytics"
                    icon="chart"
                    color="green"
                />
                <x-dashboard-action-card 
                    title="Settings" 
                    description="Configure your preferences" 
                    href="/settings"
                    icon="cog"
                    color="gray"
                />
            </div>
        </div>
    </section>

    <!-- Key Metrics Section -->
    <section class="mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-8">Key Metrics</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <x-metric-card 
                    title="Active Job Listings" 
                    value="2,300+" 
                    trend="+12%" 
                    trend-direction="up"
                    icon="briefcase"
                />
                <x-metric-card 
                    title="Qualified Candidates" 
                    value="15,000+" 
                    trend="+8%" 
                    trend-direction="up"
                    icon="users"
                />
                <x-metric-card 
                    title="Average Time to Hire" 
                    value="14 days" 
                    trend="-2 days" 
                    trend-direction="down"
                    icon="clock"
                />
                <x-metric-card 
                    title="Success Rate" 
                    value="87%" 
                    trend="+5%" 
                    trend-direction="up"
                    icon="check-circle"
                />
            </div>
        </div>
    </section>

    <!-- Features Grid Section -->
    <section class="mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Platform Features</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <x-feature-card title="Smart Hiring" color="purple">
                    <x-feature-item icon="brain">AI-powered talent matching</x-feature-item>
                    <x-feature-item icon="chart-bar">Predictive hiring analytics</x-feature-item>
                    <x-feature-item icon="academic-cap">Skill assessment automation</x-feature-item>
                </x-feature-card>

                <x-feature-card title="Workflow Automation" color="indigo">
                    <x-feature-item icon="filter">Automated candidate screening</x-feature-item>
                    <x-feature-item icon="calendar">Interview scheduling system</x-feature-item>
                    <x-feature-item icon="template">Customizable workflow templates</x-feature-item>
                </x-feature-card>

                <x-feature-card title="Data & Insights" color="blue">
                    <x-feature-item icon="chart-line">Real-time hiring analytics</x-feature-item>
                    <x-feature-item icon="trending-up">Market trend insights</x-feature-item>
                    <x-feature-item icon="dashboard">Performance metrics dashboard</x-feature-item>
                </x-feature-card>
            </div>
        </div>
    </section>

    <!-- Recent Activity Section -->
    <section class="mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                </div>
                <div class="p-6">
                    <x-activity-feed>
                        <x-activity-item 
                            time="2 hours ago" 
                            action="New application received for Senior Developer position"
                        />
                        <x-activity-item 
                            time="4 hours ago" 
                            action="Interview scheduled with candidate John Smith"
                        />
                        <x-activity-item 
                            time="1 day ago" 
                            action="New job posting: Product Manager published"
                        />
                        <x-activity-item 
                            time="2 days ago" 
                            action="Candidate Jane Doe hired for UX Designer role"
                        />
                    </x-activity-feed>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-gradient-to-r from-purple-700 to-indigo-600 rounded-xl shadow-xl overflow-hidden">
                <div class="px-6 py-12 sm:px-12 sm:py-16 lg:py-20">
                    <div class="max-w-3xl mx-auto text-center">
                        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                            Scale Your Recruitment Efforts
                        </h2>
                        <p class="mt-6 text-xl text-purple-100">
                            Unlock advanced features and analytics to supercharge your talent acquisition strategy.
                        </p>
                        <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="/careers" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-medium rounded-lg text-purple-600 bg-white hover:bg-purple-50 transition-colors duration-200">
                                View All Positions
                            </a>
                            <a href="/analytics" class="inline-flex items-center justify-center px-8 py-4 border border-white text-lg font-medium rounded-lg text-white hover:bg-white hover:bg-opacity-10 transition-colors duration-200">
                                View Analytics
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout>

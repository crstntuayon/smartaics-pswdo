<x-app-layout>
    <!-- Header Slot -->
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Total Applications -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-gray-600 font-semibold">Total Applications</h3>
                    <p class="text-3xl font-bold mt-2">{{ $totalApplications ?? 0 }}</p>
                </div>

                <!-- Pending Applications -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-gray-600 font-semibold">Pending</h3>
                    <p class="text-3xl font-bold mt-2">{{ $statusCounts['pending'] ?? 0 }}</p>
                </div>

                <!-- Approved Applications -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-gray-600 font-semibold">Approved</h3>
                    <p class="text-3xl font-bold mt-2">{{ $statusCounts['approved'] ?? 0 }}</p>
                </div>

                <!-- Denied Applications -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-gray-600 font-semibold">Denied</h3>
                    <p class="text-3xl font-bold mt-2">{{ $statusCounts['denied'] ?? 0 }}</p>
                </div>

            </div>

            <!-- Manage Users Section -->
            <div class="bg-white shadow rounded-lg p-6 flex items-center justify-between">
                <div>
                    <h3 class="text-gray-700 font-semibold text-lg">Manage Users</h3>
                    <p class="text-gray-500 text-sm mt-1">Create, edit, or delete users in the system.</p>
                </div>
                <div>
                    <a href="{{ route('admin.users.index') }}" 
                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded-md">
                        Go to Users
                    </a>
                </div>
            </div>

            <!-- Recent Applications Table -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-gray-700 font-semibold mb-4">Recent Applications</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applicant</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assistance Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted At</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentApplications ?? [] as $application)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $application->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $application->beneficiary->user->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $application->assistanceType->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap capitalize">{{ $application->status }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $application->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-6 py-4 text-center" colspan="5">No recent applications found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Optional Chart Section -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-gray-700 font-semibold mb-4">Applications Overview</h3>
                <div id="applications-chart" class="h-64 bg-gray-100 flex items-center justify-center text-gray-400">
                    Chart Placeholder
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

<x-admin-layout>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Report Details</h1>
                <p class="text-gray-600 mt-1">View report information and data</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.reports.edit', $reportId) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.reports.destroy', $reportId) }}" class="inline" data-confirm="Are you sure you want to delete this report?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Report Information -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Report Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Report ID</p>
                        <p class="font-medium text-gray-900">#{{ $reportId }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Report Name</p>
                        <p class="font-medium text-gray-900">{{ $reportName }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Type</p>
                        <p class="font-medium text-gray-900">{{ ucfirst($reportType) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Generated</p>
                        <p class="font-medium text-gray-900">{{ now()->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Date Range</p>
                        <p class="font-medium text-gray-900">{{ $dateRange ?? 'Custom' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Completed
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Report Data</h2>
                
                <div class="space-y-6">
                    <div>
                        <h3 class="text-md font-medium text-gray-900 mb-2">Summary Statistics</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="text-center p-4 bg-blue-50 rounded-lg">
                                <p class="text-2xl font-bold text-blue-600">1,234</p>
                                <p class="text-sm text-gray-600">Total Records</p>
                            </div>
                            <div class="text-center p-4 bg-green-50 rounded-lg">
                                <p class="text-2xl font-bold text-green-600">KES 456K</p>
                                <p class="text-sm text-gray-600">Total Revenue</p>
                            </div>
                            <div class="text-center p-4 bg-purple-50 rounded-lg">
                                <p class="text-2xl font-bold text-purple-600">892</p>
                                <p class="text-sm text-gray-600">Active Users</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-md font-medium text-gray-900 mb-2">Data Table</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bookings</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Users</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">May 9, 2026</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">45</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">KES 45,678</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">156</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">May 8, 2026</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">52</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">KES 38,234</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">142</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">May 7, 2026</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">38</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">KES 31,890</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">128</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
                <div class="space-y-3">
                    <button class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 inline-flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3v6m0 0l-3-3m3 3v6m0 0l-3-3m3 3v6m0 0l-3-3"/>
                        </svg>
                        Export PDF
                    </button>
                    <button class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3v6m0 0l-3-3m3 3v6m0 0l-3-3m3 3v6m0 0l-3-3"/>
                        </svg>
                        Export Excel
                    </button>
                    <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 inline-flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003-3h10a3 3 0 003 3v1m0 0l-4-4m4 4v4m0 0l-4-4m4 4v4m0 0l-4-4"/>
                        </svg>
                        Share Report
                    </button>
                    <a href="{{ route('admin.reports.edit', $reportId) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 inline-flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Report
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Report Settings</h2>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="ml-3 text-sm text-gray-700">Report completed successfully</span>
                    </div>
                    <div class="text-sm text-gray-600">
                        <p>Generated on: {{ now()->format('M d, Y H:i') }}</p>
                        <p class="text-xs mt-1">Type: {{ ucfirst($reportType) }} Report</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

<x-admin-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Report</h1>
        <p class="text-gray-600 mt-1">Update report configuration</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <form method="POST" action="{{ route('admin.reports.update', $reportId) }}" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Report Name</label>
                    <input type="text" name="name" value="{{ $reportName }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Report Type</label>
                    <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="analytics" {{ $reportType == 'analytics' ? 'selected' : '' }}>Analytics</option>
                        <option value="financial" {{ $reportType == 'financial' ? 'selected' : '' }}>Financial</option>
                        <option value="activity" {{ $reportType == 'activity' ? 'selected' : '' }}>Activity</option>
                        <option value="utilization" {{ $reportType == 'utilization' ? 'selected' : '' }}>Utilization</option>
                        <option value="custom" {{ $reportType == 'custom' ? 'selected' : '' }}>Custom</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                    <select name="date_range" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="today" {{ $dateRange == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="week" {{ $dateRange == 'week' ? 'selected' : '' }}>This Week</option>
                        <option value="month" {{ $dateRange == 'month' ? 'selected' : '' }}>This Month</option>
                        <option value="quarter" {{ $dateRange == 'quarter' ? 'selected' : '' }}>This Quarter</option>
                        <option value="year" {{ $dateRange == 'year' ? 'selected' : '' }}>This Year</option>
                        <option value="custom" {{ $dateRange == 'custom' ? 'selected' : '' }}>Custom Range</option>
                    </select>
                    @error('date_range')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Export Format</label>
                    <select name="export_format" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="pdf" {{ $exportFormat == 'pdf' ? 'selected' : '' }}>PDF</option>
                        <option value="excel" {{ $exportFormat == 'excel' ? 'selected' : '' }}>Excel</option>
                        <option value="csv" {{ $exportFormat == 'csv' ? 'selected' : '' }}>CSV</option>
                    </select>
                    @error('export_format')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Describe what this report contains">{{ $description ?? '' }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.reports.show', $reportId) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Report
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>

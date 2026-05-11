<x-admin-layout>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Car Details</h1>
                <p class="text-gray-600 mt-1">View car information</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.cars.edit', $car->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.cars.destroy', $car->id) }}" class="inline" data-confirm="Are you sure you want to delete this car?">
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
        <!-- Car Information -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Car Information</h2>
                
                <!-- Car Image -->
                @if($car->image_url)
                <div class="mb-6">
                    <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="w-full h-64 object-cover rounded-lg shadow-md">
                </div>
                @endif
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Car ID</p>
                        <p class="font-medium text-gray-900">#{{ $car->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Plate Number</p>
                        <p class="font-medium text-gray-900">{{ $car->plate_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-medium text-gray-900">{{ $car->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Brand</p>
                        <p class="font-medium text-gray-900">{{ $car->brand }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Model</p>
                        <p class="font-medium text-gray-900">{{ $car->model }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Year</p>
                        <p class="font-medium text-gray-900">{{ $car->year }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Mileage</p>
                        <p class="font-medium text-gray-900">{{ number_format($car->mileage) }} km</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Daily Rate</p>
                        <p class="font-medium text-gray-900">KES {{ number_format($car->price_per_day) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Transmission</p>
                        <p class="font-medium text-gray-900">{{ ucfirst($car->transmission) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Fuel Type</p>
                        <p class="font-medium text-gray-900">{{ ucfirst($car->fuel_type) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $car->status == 'available' ? 'bg-green-100 text-green-800' : 
                               ($car->status == 'booked' ? 'bg-red-100 text-red-800' : 
                               'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($car->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Location</p>
                        <p class="font-medium text-gray-900">{{ $car->location ?? 'Not specified' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Chassis Number</p>
                        <p class="font-medium text-gray-900">{{ $car->chassis_number ?? 'Not specified' }}</p>
                    </div>
                    <div class="md:col-span-2 lg:col-span-3">
                        <p class="text-sm text-gray-600">Description</p>
                        <p class="font-medium text-gray-900">{{ $car->description ?? 'No description available' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Booking Statistics</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-blue-600">{{ $car->bookings()->count() }}</p>
                        <p class="text-sm text-gray-600">Total Bookings</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">{{ $car->bookings()->where('status', 'approved')->count() }}</p>
                        <p class="text-sm text-gray-600">Approved</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-yellow-600">{{ $car->bookings()->where('status', 'pending')->count() }}</p>
                        <p class="text-sm text-gray-600">Pending</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Bookings</h2>
                @if($car->bookings()->count() > 0)
                    <div class="space-y-3">
                        @foreach($car->bookings()->latest()->take(5)->get() as $booking)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-sm font-medium text-gray-600">
                                        {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $booking->start_date }} → {{ $booking->end_date }}</p>
                                    </div>
                                </div>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $booking->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($booking->status == 'rejected' ? 'bg-red-100 text-red-800' : 
                                       'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-gray-500">No bookings yet for this car</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
                <div class="space-y-3">
                    <a href="{{ route('admin.bookings.create') }}?car_id={{ $car->id }}" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 inline-flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Create Booking
                    </a>
                    <a href="{{ route('admin.cars.edit', $car->id) }}" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Car
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Status</h2>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="ml-3 text-sm text-gray-700">Active</span>
                    </div>
                    <div class="text-sm text-gray-600">
                        <p>Available for bookings</p>
                        <p class="text-xs mt-1">Last updated: {{ $car->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

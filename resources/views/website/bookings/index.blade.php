<x-website-layout>
    <div class="bg-gray-50 min-h-screen pt-24 pb-20">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
                <div>
                    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">My Bookings</h1>
                    <p class="text-gray-600 mt-2 text-lg">Manage your reservations and view rental history.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-100 flex items-center">
                        <span class="text-gray-500 mr-2">Total Spent:</span>
                        <span class="text-2xl font-bold text-blue-600">KES {{ number_format($totalSpent) }}</span>
                    </div>
                    <a href="{{ route('cars.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        New Booking
                    </a>
                </div>
            </div>

            <!-- Bookings List -->
            <div class="space-y-6">
                @forelse($bookings as $booking)
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="flex flex-col lg:flex-row">
                            <!-- Car Image Overlay -->
                            <div class="lg:w-72 h-48 lg:h-auto relative bg-gray-100">
                                <img src="{{ $booking->car->image_url }}" alt="{{ $booking->car->name }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-r from-black/20 to-transparent"></div>
                                <div class="absolute top-4 left-4">
                                    <span class="bg-white/90 backdrop-blur-md text-blue-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                                        {{ $booking->car->brand }}
                                    </span>
                                </div>
                            </div>

                            <!-- Booking Info -->
                            <div class="flex-1 p-8">
                                <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
                                    <div>
                                        <h3 class="text-2xl font-bold text-gray-900">{{ $booking->car->name }}</h3>
                                        <p class="text-gray-500 flex items-center mt-1">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            Pickup: {{ $booking->car->location ?? 'Nairobi' }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="text-right">
                                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Status</span>
                                            <span class="px-4 py-1.5 rounded-full text-sm font-bold shadow-sm {{ $booking->status === 'approved' ? 'bg-green-100 text-green-700' : ($booking->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                                    <div>
                                        <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">From</span>
                                        <span class="text-gray-900 font-semibold text-lg">{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Until</span>
                                        <span class="text-gray-900 font-semibold text-lg">{{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Days</span>
                                        <span class="text-gray-900 font-semibold text-lg">
                                            {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) }} Days
                                        </span>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Total Amount</span>
                                        <span class="text-blue-600 font-bold text-xl">KES {{ number_format($booking->total_amount) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl p-16 text-center shadow-sm border border-gray-100">
                        <div class="w-24 h-24 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">No bookings yet</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto text-lg">Your rental journey starts here! Browse our fleet and find the perfect car for your next adventure.</p>
                        <a href="{{ route('cars.index') }}" class="inline-flex items-center bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-lg hover:shadow-xl">
                            Explore Cars
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-website-layout>

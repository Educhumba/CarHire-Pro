<x-website-layout>
    <!-- Hero Header with Search & Filters -->
    <div class="relative bg-slate-900 pt-12 pb-24 overflow-hidden">
        <!-- Background Patterns -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="7" cy="7" r="7"/%3E%3Ccircle cx="53" cy="7" r="7"/%3E%3Ccircle cx="30" cy="30" r="7"/%3E%3Ccircle cx="7" cy="53" r="7"/%3E%3Ccircle cx="53" cy="53" r="7"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Explore Our Premium Fleet</h1>
            </div>

            <!-- Premium Search Bar -->
            <div class="max-w-5xl mx-auto">
                <div class="bg-white/95 backdrop-blur-md p-4 rounded-2xl shadow-2xl">
                    <form action="{{ route('cars.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-5 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   class="block w-full pl-10 pr-3 py-4 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-transparent text-gray-900 placeholder-gray-400 transition-all" 
                                   placeholder="Search by brand, model or name...">
                        </div>
                        
                        <div class="md:col-span-3">
                            <select name="brand" class="block w-full py-4 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-transparent text-gray-900 transition-all appearance-none bg-no-repeat bg-right pr-10" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22%236B7280%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22/%3E%3C/svg%3E'); background-size: 1.5em;">
                                <option value="">All Brands</option>
                                @foreach($brands ?? [] as $brand)
                                    <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>{{ ucfirst($brand) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <select name="type" class="block w-full py-4 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-transparent text-gray-900 transition-all appearance-none bg-no-repeat bg-right pr-10" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22%236B7280%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22/%3E%3C/svg%3E'); background-size: 1.5em;">
                                <option value="">Body Type</option>
                                <option value="economy" {{ request('type') == 'economy' ? 'selected' : '' }}>Economy</option>
                                <option value="luxury" {{ request('type') == 'luxury' ? 'selected' : '' }}>Luxury</option>
                                <option value="suv" {{ request('type') == 'suv' ? 'selected' : '' }}>SUV</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="bg-gray-50 min-h-screen -mt-12 pb-20">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Filter Pills & Count -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('cars.index') }}" class="inline-flex items-center justify-center px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-center {{ !request('type') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                        All Cars
                    </a>
                    @foreach(['Economy', 'Luxury', 'SUV'] as $type)
                        <a href="{{ route('cars.index', ['type' => strtolower($type)]) }}" 
                           class="inline-flex items-center justify-center px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-center {{ request('type') == strtolower($type) ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                            {{ $type }}
                        </a>
                    @endforeach
                </div>
                <div class="text-gray-500 font-medium bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                    Showing <span class="text-blue-600 font-bold">{{ $cars->count() }}</span> vehicles
                </div>
            </div>

            <!-- Cars Grid -->
            @forelse($cars as $car)
                @if($loop->first) <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"> @endif
                <article class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden group border border-gray-100 flex flex-col h-full">
                    <div class="relative h-64 bg-gradient-to-br from-blue-50 to-purple-50 overflow-hidden">
                        <img src="{{ $car->image_url }}" alt="{{ $car->brand }} {{ $car->model }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/90 backdrop-blur-md text-blue-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm">
                                {{ $car->brand }}
                            </span>
                        </div>
                        <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                            {{ ucfirst($car->status) }}
                        </div>
                    </div>
                    
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $car->brand }} {{ $car->model }}</h3>
                        </div>

                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-3xl font-extrabold text-blue-600">KES {{ number_format($car->price_per_day, 0) }}</span>
                            <span class="text-gray-500 font-medium">/day</span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-8 text-sm">
                            <div class="flex items-center text-gray-600 bg-gray-50 p-2.5 rounded-xl">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                {{ ucfirst($car->fuel_type) }}
                            </div>
                            <div class="flex items-center text-gray-600 bg-gray-50 p-2.5 rounded-xl">
                                <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                {{ ucfirst($car->transmission) }}
                            </div>
                            <div class="flex items-center text-gray-600 bg-gray-50 p-2.5 rounded-xl">
                                <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $car->year }}
                            </div>
                            <div class="flex items-center text-gray-600 bg-gray-50 p-2.5 rounded-xl">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $car->location ?? 'Nairobi' }}
                            </div>
                        </div>

                        <div class="mt-auto flex gap-3">
                            <a href="{{ route('cars.show', $car) }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-900 font-bold py-3 rounded-xl transition-all text-center">
                                Details
                            </a>
                            <a href="{{ route('cars.show', $car) }}" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 rounded-xl transition-all text-center shadow-md">
                                Book Now
                            </a>
                        </div>
                    </div>
                </article>
                @if($loop->last) </div> @endif
            @empty
                <div class="bg-white rounded-3xl p-12 text-center shadow-xl border border-gray-100">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No cars match your search</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">We couldn't find any vehicles matching your current filters. Try broadening your search or resetting filters.</p>
                    <a href="{{ route('cars.index') }}" class="inline-flex items-center bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-lg">
                        Clear All Filters
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-website-layout>

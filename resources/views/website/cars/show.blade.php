<x-website-layout>
    <div class="bg-slate-50 min-h-screen pt-20 pb-20">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Navigation Breadcrumb -->
            <nav class="flex mb-8 items-center space-x-2 text-sm font-medium text-slate-500">
                <a href="/" class="hover:text-blue-600 transition-colors">Home</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="/cars" class="hover:text-blue-600 transition-colors">Browse Cars</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-900">{{ $car->brand }} {{ $car->model }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Left Column: Visuals & Content -->
                <div class="lg:col-span-8 space-y-12">
                    <!-- Main Display -->
                    <section class="space-y-6">
                        <div class="relative group rounded-[2.5rem] overflow-hidden shadow-2xl bg-white border border-white/20">
                            <img src="{{ $car->image_url }}" 
                                 alt="{{ $car->name }}" 
                                 class="w-full h-[500px] object-cover transition-transform duration-700 group-hover:scale-105">
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            
                            <!-- Badges -->
                            <div class="absolute top-8 left-8 flex flex-col gap-3">
                                <span class="bg-white/95 backdrop-blur-md text-blue-600 px-6 py-2 rounded-full text-sm font-bold shadow-lg uppercase tracking-widest">
                                    {{ $car->brand }}
                                </span>
                                <span class="bg-blue-600 text-white px-6 py-2 rounded-full text-sm font-bold shadow-lg uppercase tracking-widest">
                                    {{ $car->year }}
                                </span>
                            </div>

                            @if($car->status === 'available')
                                <div class="absolute top-8 right-8 bg-green-500 text-white px-6 py-2 rounded-full text-sm font-bold shadow-lg flex items-center space-x-2">
                                    <span class="relative flex h-3 w-3">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
                                    </span>
                                    <span>Available Now</span>
                                </div>
                            @endif
                        </div>

                        <!-- Gallery Thumbnails -->
                        <div class="grid grid-cols-4 gap-4">
                            @for($i = 0; $i < 4; $i++)
                                <div class="relative h-24 rounded-2xl overflow-hidden border-2 border-transparent hover:border-blue-600 transition-all cursor-pointer shadow-sm group">
                                    <img src="{{ $car->image_url }}" class="w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all">
                                    @if($i == 3)
                                        <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center text-white font-bold">+4 Photos</div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                    </section>

                    <!-- Specifications Grid -->
                    <section class="bg-white rounded-[2rem] p-10 shadow-sm border border-slate-100">
                        <h2 class="text-2xl font-bold text-slate-900 mb-8 flex items-center">
                            <span class="w-2 h-8 bg-blue-600 rounded-full mr-4"></span>
                            Vehicle Specifications
                        </h2>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 transition-all hover:shadow-md">
                                <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Transmission</span>
                                <span class="text-lg font-bold text-slate-900">{{ ucfirst($car->transmission) }}</span>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 transition-all hover:shadow-md">
                                <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Fuel Type</span>
                                <span class="text-lg font-bold text-slate-900">{{ ucfirst($car->fuel_type) }}</span>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 transition-all hover:shadow-md">
                                <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Plate</span>
                                <span class="text-lg font-bold text-slate-900">{{ $car->plate_number }}</span>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 transition-all hover:shadow-md">
                                <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Mileage</span>
                                <span class="text-lg font-bold text-slate-900">{{ number_format($car->mileage) }} KM</span>
                            </div>
                        </div>
                    </section>

                    <!-- About Section -->
                    <section class="bg-white rounded-[2rem] p-10 shadow-sm border border-slate-100">
                        <h2 class="text-2xl font-bold text-slate-900 mb-6 flex items-center">
                            <span class="w-2 h-8 bg-purple-600 rounded-full mr-4"></span>
                            About This Vehicle
                        </h2>
                        <div class="prose prose-lg text-slate-600 max-w-none">
                            <p>{{ $car->description ?? 'Experience the perfect blend of performance and luxury with this exceptional vehicle. Meticulously maintained and fully equipped for your comfort, it\'s the ideal choice for business or adventure.' }}</p>
                        </div>
                        
                        <!-- Amenities -->
                        <div class="mt-8 pt-8 border-t border-slate-100 grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach(['Air Conditioning', 'Bluetooth Support', 'GPS Navigation', 'USB Port', 'Safety Airbags', 'Leather Seats'] as $amenity)
                                <div class="flex items-center text-slate-700 space-x-3">
                                    <div class="bg-green-100 p-1 rounded-full">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <span class="text-sm font-medium">{{ $amenity }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <!-- Right Column: Sticky Booking Widget -->
                <div class="lg:col-span-4">
                    <div class="sticky top-32 space-y-6">
                        <div class="bg-white rounded-[2rem] p-8 shadow-xl border border-slate-100 overflow-hidden relative">
                            <!-- Header Gradient -->
                            <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-600 to-purple-600"></div>
                            
                            <h1 class="text-3xl font-black text-slate-900 mb-2">{{ $car->name }}</h1>
                            <p class="text-slate-500 mb-8">{{ $car->brand }} {{ $car->model }}</p>
                            
                            <div class="bg-slate-50 rounded-2xl p-6 mb-8 border border-slate-100">
                                <div class="flex items-end space-x-2">
                                    <span class="text-4xl font-black text-blue-600">KES {{ number_format($car->price_per_day) }}</span>
                                    <span class="text-slate-500 font-bold mb-1">/ day</span>
                                </div>
                                <p class="text-xs text-slate-400 mt-2 font-bold uppercase tracking-widest">Insurance & Taxes Included</p>
                            </div>

                            @if($car->status === 'available')
                                <form method="POST" action="/bookings/{{ $car->id }}" class="space-y-6">
                                    @csrf
                                    <div class="space-y-4">
                                        <div class="relative">
                                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Pickup Date</label>
                                            <input type="date" name="start_date" 
                                                   class="w-full px-5 py-4 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-slate-900 font-bold transition-all" 
                                                   required min="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="relative">
                                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Return Date</label>
                                            <input type="date" name="end_date" 
                                                   class="w-full px-5 py-4 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-slate-900 font-bold transition-all" 
                                                   required min="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>

                                    @auth
                                        <button type="submit" 
                                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-black text-lg transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center space-x-3 group">
                                            <span>Book This {{ $car->brand }} Now</span>
                                            <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                            </svg>
                                        </button>
                                    @else
                                        <a href="{{ route('login') }}" 
                                           class="w-full bg-slate-900 hover:bg-slate-800 text-white py-4 rounded-2xl font-black text-lg transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center space-x-3 group">
                                            <span>Login to Book</span>
                                            <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                            </svg>
                                        </a>
                                        <p class="text-center text-xs text-slate-500 mt-2 font-medium">You need to be logged in to make a reservation</p>
                                    @endauth
                                    <div class="flex items-center justify-center space-x-6 mt-6">
                                        <div class="flex items-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                            <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.9L10 1.154l7.834 3.746v5.203c0 5.091-3.334 9.854-7.834 11.052-4.5-1.198-7.834-5.961-7.834-11.052V4.9zM10 8a1 1 0 100-2 1 1 0 000 2zm1 2H9v4h2v-4z" clip-rule="evenodd"/></svg>
                                            Secure
                                        </div>
                                        <div class="flex items-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                            <svg class="w-3 h-3 mr-1 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                                            24/7 Support
                                        </div>
                                        <div class="flex items-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                            <svg class="w-3 h-3 mr-1 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            Instant
                                        </div>
                                    </div>
                                </form>
                            @else
                                <div class="p-6 bg-red-50 rounded-2xl border border-red-100 text-center">
                                    <span class="block text-red-600 font-black uppercase tracking-widest text-sm mb-2">Unavailable</span>
                                    <p class="text-slate-600 text-sm">This vehicle is currently {{ $car->status }}. Please check back later.</p>
                                    <a href="/cars" class="block mt-6 text-blue-600 font-bold hover:underline">Browse Alternatives</a>
                                </div>
                            @endif

                            <div class="mt-8 pt-8 border-t border-slate-100 flex items-center justify-between">
                                <div class="flex -space-x-3">
                                    @for($i = 0; $i < 4; $i++)
                                        <div class="w-10 h-10 rounded-full border-4 border-white bg-slate-200"></div>
                                    @endfor
                                </div>
                                <span class="text-xs font-bold text-slate-400">12 people viewing this car</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Cars Section -->
            @if($relatedCars->count() > 0)
            <section class="mt-24 pt-24 border-t border-slate-200">
                <div class="flex items-center justify-between mb-12">
                    <h2 class="text-3xl font-black text-slate-900">Recommended For You</h2>
                    <a href="/cars" class="text-blue-600 font-bold hover:underline">See all cars</a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedCars as $related)
                        <article class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-2xl transition-all duration-500 group">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute top-6 left-6">
                                    <span class="bg-white/95 backdrop-blur-md text-blue-600 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-lg">
                                        KES {{ number_format($related->price_per_day) }} / day
                                    </span>
                                </div>
                            </div>
                            <div class="p-8">
                                <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors">{{ $related->brand }} {{ $related->model }}</h3>
                                <p class="text-slate-500 text-sm mb-6">{{ $related->transmission }} • {{ $related->fuel_type }}</p>
                                <a href="{{ route('cars.show', $related->id) }}" class="inline-flex items-center text-blue-600 font-black text-sm uppercase tracking-widest hover:translate-x-2 transition-transform">
                                    View Details
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
            @endif
        </div>
    </div>
</x-website-layout>
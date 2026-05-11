<x-website-layout>
    <!-- Premium Hero Section -->
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-slate-900">
        <!-- Background Image with Motion Effect -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                 alt="Luxury BMW" 
                 class="w-full h-full object-cover scale-105 animate-slow-zoom">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 via-slate-900/40 to-slate-900"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <!-- Content Container (Using Gradients for better visibility and premium feel) -->
            <div class="inline-block space-y-12 max-w-5xl mx-auto">
                <!-- Floating Badge -->
                <div class="inline-flex items-center space-x-2 px-6 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full border border-white/10 shadow-[0_0_20px_rgba(37,99,235,0.3)] animate-bounce-slow">
                    <span class="flex h-2 w-2 rounded-full bg-white shadow-[0_0_10px_rgba(255,255,255,0.8)]"></span>
                    <span class="text-xs font-black text-white uppercase tracking-[0.2em]">Premium Car Rental Service</span>
                </div>
                
                <!-- Majestic Heading -->
                <div class="space-y-8">
                    <div class="inline-block bg-slate-900 p-8 md:p-12 rounded-[3rem] border border-white/10 shadow-2xl">
                        <h1 class="text-6xl md:text-8xl font-black text-white leading-tight tracking-tighter drop-shadow-[0_10px_10px_rgba(0,0,0,0.5)]">
                            Elevate Your <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400">Experience</span>
                        </h1>
                    </div>
                    
                    <div class="block">
                        <p class="text-xl md:text-2xl text-slate-100 max-w-2xl mx-auto font-medium leading-relaxed drop-shadow-[0_5px_5px_rgba(0,0,0,0.5)] bg-slate-800 py-6 px-10 rounded-3xl inline-block border border-white/10 shadow-2xl">
                            Discover a world where luxury meets the open road. <br class="hidden md:block">
                            Your exclusive journey starts with our elite collection.
                        </p>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-6 pt-8">
                    <a href="/cars" class="group relative px-12 py-6 bg-gradient-to-r from-blue-600 to-blue-700 overflow-hidden rounded-2xl transition-all hover:scale-105 active:scale-95 shadow-[0_20px_50px_rgba(37,99,235,0.4)]">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                        <span class="relative flex items-center space-x-3 text-white font-black text-lg uppercase tracking-wider">
                            <span>Explore Fleet</span>
                            <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </span>
                    </a>
                    
                    <a href="#how-it-works" class="px-12 py-6 bg-slate-800 border border-white/20 hover:bg-slate-700 text-white rounded-2xl font-black text-lg uppercase tracking-wider transition-all hover:border-white/40 shadow-xl">
                        Our Process
                    </a>
                </div>

                <!-- Stats / Features with Solid Backgrounds -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 pt-12 mt-12">
                    <div class="bg-blue-600 p-8 rounded-[2.5rem] border border-white/10 shadow-2xl hover:bg-blue-500 transition-all duration-300 transform hover:-translate-y-2 group">
                        <div class="text-4xl font-black text-white mb-2 group-hover:scale-110 transition-transform">50+</div>
                        <div class="text-[11px] font-extrabold text-blue-100 uppercase tracking-[0.2em]">Luxury Models</div>
                    </div>
                    <div class="bg-indigo-600 p-8 rounded-[2.5rem] border border-white/10 shadow-2xl hover:bg-indigo-500 transition-all duration-300 transform hover:-translate-y-2 group">
                        <div class="text-4xl font-black text-white mb-2 group-hover:scale-110 transition-transform">24/7</div>
                        <div class="text-[11px] font-extrabold text-indigo-100 uppercase tracking-[0.2em]">VIP Support</div>
                    </div>
                    <div class="bg-purple-600 p-8 rounded-[2.5rem] border border-white/10 shadow-2xl hover:bg-purple-500 transition-all duration-300 transform hover:-translate-y-2 group">
                        <div class="text-4xl font-black text-white mb-2 group-hover:scale-110 transition-transform">100%</div>
                        <div class="text-[11px] font-extrabold text-purple-100 uppercase tracking-[0.2em]">Insured Fleet</div>
                    </div>
                    <div class="bg-slate-800 p-8 rounded-[2.5rem] border border-white/10 shadow-2xl hover:bg-slate-700 transition-all duration-300 transform hover:-translate-y-2 group">
                        <div class="text-4xl font-black text-white mb-2 group-hover:scale-110 transition-transform">0%</div>
                        <div class="text-[11px] font-extrabold text-slate-200 uppercase tracking-[0.2em]">Hidden Fees</div>
                    </div>
                </div>
            </div>
            </div>
            </div>
        </div>

        <!-- Animated Scroll Mouse -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2">
            <div class="w-[30px] h-[50px] border-2 border-white/30 rounded-full flex justify-center pt-2">
                <div class="w-1 h-3 bg-blue-500 rounded-full animate-scroll-mouse"></div>
            </div>
        </div>
    </div>

    <style>
        @keyframes slow-zoom {
            0% { transform: scale(1); }
            100% { transform: scale(1.1); }
        }
        .animate-slow-zoom {
            animation: slow-zoom 20s infinite alternate ease-in-out;
        }
        @keyframes scroll-mouse {
            0% { transform: translateY(0); opacity: 1; }
            100% { transform: translateY(15px); opacity: 0; }
        }
        .animate-scroll-mouse {
            animation: scroll-mouse 2s infinite;
        }
        .animate-bounce-slow {
            animation: bounce 3s infinite;
        }
    </style>

        <main>

        <!-- Featured Cars Section -->
        <section class="py-20 bg-gray-50" aria-labelledby="featured-cars-heading">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 id="featured-cars-heading" class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Featured Cars</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">Choose from our premium selection of well-maintained vehicles</p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($featuredCars as $car)
                    <article class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden group">
                        <div class="relative h-48 bg-gradient-to-br from-blue-100 to-purple-100">
                            <img src="{{ $car->image_url }}" alt="{{ $car->brand }} {{ $car->model }}" class="w-full h-full object-cover group-hover:-translate-y-1 transition-transform duration-300">
                            <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                {{ ucfirst($car->status) }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $car->brand }} {{ $car->model }}</h3>
                            <div class="text-2xl font-bold text-blue-600 mb-4">KES {{ number_format($car->price_per_day, 0) }}/day</div>
                            <div class="grid grid-cols-2 gap-3 mb-6 text-sm">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    {{ ucfirst($car->fuel_type) }}
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    {{ $car->type ?? '5 Seats' }}
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                    </svg>
                                    {{ ucfirst($car->transmission) }}
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $car->year }}
                                </div>
                            </div>
                            <a href="{{ route('cars.show', $car) }}" class="block w-full text-center bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold py-3 rounded-lg transition-all duration-300 transform hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                                Book Now
                            </a>
                        </div>
                    </article>
                    @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 text-lg">No featured cars available at the moment.</p>
                    </div>
                    @endforelse
                </div>
                
                <div class="text-center mt-12">
                    <a href="/cars" class="inline-flex items-center bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold py-3 px-8 rounded-lg transition-all duration-300 transform hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                        View All Cars
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="py-20 bg-white" aria-labelledby="how-it-works-heading">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 id="how-it-works-heading" class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">Rent your perfect car in three simple steps</p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Step 1 -->
                    <div class="text-center">
                        <div class="relative mb-8">
                            <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto text-white text-2xl font-bold shadow-lg">
                                1
                            </div>
                            <div class="hidden md:block absolute top-10 left-full w-full h-0.5 bg-gradient-to-r from-blue-500 to-purple-500"></div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Search & Select</h3>
                        <p class="text-gray-600">Browse our extensive fleet and choose the perfect car for your needs and budget</p>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="text-center">
                        <div class="relative mb-8">
                            <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto text-white text-2xl font-bold shadow-lg">
                                2
                            </div>
                            <div class="hidden md:block absolute top-10 left-full w-full h-0.5 bg-gradient-to-r from-blue-500 to-purple-500"></div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Book & Pay</h3>
                        <p class="text-gray-600">Complete your booking with our secure payment system and instant confirmation</p>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="text-center">
                        <div class="relative mb-8">
                            <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mx-auto text-white text-2xl font-bold shadow-lg">
                                3
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Pickup & Drive</h3>
                        <p class="text-gray-600">Collect your car at the scheduled time and enjoy your journey with confidence</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Car Hire Pro -->
        <section class="py-24 bg-gray-50" aria-labelledby="why-choose-heading">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 id="why-choose-heading" class="text-3xl md:text-5xl font-black text-gray-900 mb-4">Why Choose CarHire Pro?</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">We set the standard for premium car rentals with unmatched service and quality.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 text-center group hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <div class="w-20 h-20 bg-blue-50 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:rotate-12 transition-all duration-500">
                            <svg class="w-10 h-10 text-blue-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Maximum Safety</h3>
                        <p class="text-gray-600 leading-relaxed">Every vehicle undergoes rigorous multi-point safety inspections before every rental.</p>
                    </div>
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 text-center group hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <div class="w-20 h-20 bg-indigo-50 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-indigo-600 group-hover:rotate-12 transition-all duration-500">
                            <svg class="w-10 h-10 text-indigo-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">24/7 Support</h3>
                        <p class="text-gray-600 leading-relaxed">Our dedicated concierge team is available around the clock to assist you anywhere.</p>
                    </div>
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 text-center group hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <div class="w-20 h-20 bg-purple-50 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-purple-600 group-hover:rotate-12 transition-all duration-500">
                            <svg class="w-10 h-10 text-purple-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Best Price</h3>
                        <p class="text-gray-600 leading-relaxed">Enjoy premium luxury at competitive rates with no hidden fees or surprises.</p>
                    </div>
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 text-center group hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-slate-900 group-hover:rotate-12 transition-all duration-500">
                            <svg class="w-10 h-10 text-slate-900 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Flexible Pickups</h3>
                        <p class="text-gray-600 leading-relaxed">We deliver your car to your preferred location, including airports and hotels.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Testimonials -->
        <section class="py-20 bg-white" aria-labelledby="testimonials-heading">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 id="testimonials-heading" class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">What Our Customers Say</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">Real experiences from real customers who trust our service</p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Testimonial 1 -->
                    <article class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center mb-4">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=60&h=60&fit=crop&crop=face" alt="John Smith" class="w-12 h-12 rounded-full mr-4">
                            <div>
                                <h4 class="font-semibold text-gray-900">John Smith</h4>
                                <div class="flex text-yellow-400">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </div>
                            </div>
                        </div>
                        <blockquote class="text-gray-700 italic">
                            "Excellent service! The car was clean, well-maintained, and the booking process was seamless. Will definitely use again!"
                        </blockquote>
                    </article>

                    <!-- Testimonial 2 -->
                    <article class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center mb-4">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=60&h=60&fit=crop&crop=face" alt="Sarah Johnson" class="w-12 h-12 rounded-full mr-4 object-cover">
                            <div>
                                <h4 class="font-semibold text-gray-900">Sarah Johnson</h4>
                                <div class="flex text-yellow-400">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </div>
                            </div>
                        </div>
                        <blockquote class="text-gray-700 italic">
                            "Great prices and amazing customer service. The staff was very helpful and made sure I got the perfect car for my trip."
                        </blockquote>
                    </article>

                    <!-- Testimonial 3 -->
                    <article class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center mb-4">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop&crop=face" alt="Mike Davis" class="w-12 h-12 rounded-full mr-4">
                            <div>
                                <h4 class="font-semibold text-gray-900">Mike Davis</h4>
                                <div class="flex text-yellow-400">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </div>
                            </div>
                        </div>
                        <blockquote class="text-gray-700 italic">
                            "Best car rental experience I've had! The online booking system is user-friendly and the cars are always in excellent condition."
                        </blockquote>
                    </article>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-20 bg-gray-50" aria-labelledby="faq-heading">
            <div class="max-w-4xl mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 id="faq-heading" class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
                    <p class="text-xl text-gray-600">Everything you need to know about our car rental service</p>
                </div>
                
                <div class="space-y-4">
                    <!-- FAQ 1 -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="w-full px-6 py-4 text-left bg-white hover:bg-gray-100 transition-colors focus:outline-none focus:bg-gray-100" aria-expanded="false" aria-controls="faq-1" onclick="let expanded = this.getAttribute('aria-expanded') === 'true'; this.setAttribute('aria-expanded', !expanded); this.nextElementSibling.classList.toggle('hidden')">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-900">What documents do I need to rent a car?</h3>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>
                        <div id="faq-1" class="hidden px-6 py-4 bg-white" role="region">
                            <p class="text-gray-600">You'll need a valid driver's license (held for at least 1 year), a credit card in your name, and a form of identification (passport or national ID). International visitors may need an International Driving Permit.</p>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="w-full px-6 py-4 text-left bg-white hover:bg-gray-100 transition-colors focus:outline-none focus:bg-gray-100" aria-expanded="false" aria-controls="faq-2" onclick="let expanded = this.getAttribute('aria-expanded') === 'true'; this.setAttribute('aria-expanded', !expanded); this.nextElementSibling.classList.toggle('hidden')">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-900">What is included in the rental price?</h3>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>
                        <div id="faq-2" class="hidden px-6 py-4 bg-white" role="region">
                            <p class="text-gray-600">Our rental prices include basic insurance, unlimited mileage, 24/7 roadside assistance, and standard maintenance. Additional services like GPS navigation, child seats, and additional insurance coverage are available for extra fees.</p>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="w-full px-6 py-4 text-left bg-white hover:bg-gray-100 transition-colors focus:outline-none focus:bg-gray-100" aria-expanded="false" aria-controls="faq-3" onclick="let expanded = this.getAttribute('aria-expanded') === 'true'; this.setAttribute('aria-expanded', !expanded); this.nextElementSibling.classList.toggle('hidden')">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-900">Can I cancel or modify my reservation?</h3>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>
                        <div id="faq-3" class="hidden px-6 py-4 bg-white" role="region">
                            <p class="text-gray-600">Yes, you can cancel or modify your reservation up to 24 hours before pickup time without any penalty. Cancellations within 24 hours may incur a fee. Modifications are subject to vehicle availability.</p>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="w-full px-6 py-4 text-left bg-white hover:bg-gray-100 transition-colors focus:outline-none focus:bg-gray-100" aria-expanded="false" aria-controls="faq-4" onclick="let expanded = this.getAttribute('aria-expanded') === 'true'; this.setAttribute('aria-expanded', !expanded); this.nextElementSibling.classList.toggle('hidden')">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-900">What is the minimum age requirement?</h3>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>
                        <div id="faq-4" class="hidden px-6 py-4 bg-white" role="region">
                            <p class="text-gray-600">The minimum age to rent a car is 21 years old. Drivers aged 21-24 may be subject to a young driver surcharge. Premium and luxury vehicles may require drivers to be 25 or older.</p>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="w-full px-6 py-4 text-left bg-white hover:bg-gray-100 transition-colors focus:outline-none focus:bg-gray-100" aria-expanded="false" aria-controls="faq-5" onclick="let expanded = this.getAttribute('aria-expanded') === 'true'; this.setAttribute('aria-expanded', !expanded); this.nextElementSibling.classList.toggle('hidden')">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-900">Do you offer one-way rentals?</h3>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>
                        <div id="faq-5" class="hidden px-6 py-4 bg-white" role="region">
                            <p class="text-gray-600">Yes, we offer one-way rentals between our locations. Additional fees may apply depending on the distance between pickup and drop-off locations. Please check availability when making your reservation.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trusted Brands -->
        <section class="py-16 bg-white" aria-labelledby="brands-heading">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 id="brands-heading" class="text-2xl font-bold text-gray-900 mb-4">Trusted by Leading Brands</h2>
                    <p class="text-gray-600">We partner with the world's most trusted automotive brands</p>
                </div>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center">
                    <div class="flex justify-center items-center h-16 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                        <span class="text-2xl font-bold text-gray-400">Mercedes</span>
                    </div>
                    <div class="flex justify-center items-center h-16 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                        <span class="text-2xl font-bold text-gray-400">BMW</span>
                    </div>
                    <div class="flex justify-center items-center h-16 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                        <span class="text-2xl font-bold text-gray-400">Audi</span>
                    </div>
                    <div class="flex justify-center items-center h-16 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                        <span class="text-2xl font-bold text-gray-400">Tesla</span>
                    </div>
                    <div class="flex justify-center items-center h-16 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                        <span class="text-2xl font-bold text-gray-400">Toyota</span>
                    </div>
                    <div class="flex justify-center items-center h-16 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                        <span class="text-2xl font-bold text-gray-400">Ford</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white" aria-labelledby="cta-heading">
            <div class="max-w-4xl mx-auto px-6 text-center">
                <h2 id="cta-heading" class="text-3xl md:text-4xl font-bold mb-4">Ready to Start Your Journey?</h2>
                <p class="text-xl mb-8 text-blue-100">Join thousands of satisfied customers and experience the best car rental service</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/cars" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-colors inline-block focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600">
                        Browse All Cars
                    </a>
                    <a href="/contact" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-blue-600 transition-all inline-block focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600">
                        Contact Us
                    </a>
                </div>
            </div>
        </section>

        </main>
</x-website-layout>>

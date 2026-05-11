<x-admin-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Car</h1>
        <p class="text-gray-600 mt-1">Update car information</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <form method="POST" action="{{ route('admin.cars.update', $car->id) }}" class="p-6" enctype="multipart/form-data" id="carEditForm">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Plate Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Plate Number *</label>
                    <input type="text" name="plate_number" value="{{ $car->plate_number }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., KAB 123C" required maxlength="10" id="plateNumber">
                    @error('plate_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Car Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Car Name *</label>
                    <input type="text" name="name" value="{{ $car->name }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., Toyota Camry" required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Brand -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Brand *</label>
                    <input type="text" name="brand" value="{{ $car->brand }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., Toyota" required>
                    @error('brand')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Model -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Model *</label>
                    <input type="text" name="model" value="{{ $car->model }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., Camry" required>
                    @error('model')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Year *</label>
                    <input type="number" name="year" min="2010" max="{{ date('Y') + 1 }}" value="{{ $car->year }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., 2023" required>
                    @error('year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price Per Day -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price Per Day (KES) *</label>
                    <input type="text" name="price_per_day" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., 3,500.00" required id="pricePerDay" value="{{ number_format($car->price_per_day, 2) }}">
                    <input type="hidden" name="price_per_day_raw" id="pricePerDayRaw" value="{{ $car->price_per_day }}">
                    @error('price_per_day')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mileage -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mileage (km)</label>
                    <input type="text" name="mileage" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., 25,000" id="mileage" value="{{ number_format($car->mileage) }}">
                    <input type="hidden" name="mileage_raw" id="mileageRaw" value="{{ $car->mileage }}">
                    @error('mileage')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Transmission -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transmission</label>
                    <select name="transmission" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="automatic" {{ $car->transmission == 'automatic' ? 'selected' : '' }}>Automatic</option>
                        <option value="manual" {{ $car->transmission == 'manual' ? 'selected' : '' }}>Manual</option>
                    </select>
                    @error('transmission')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fuel Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fuel Type</label>
                    <select name="fuel_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="petrol" {{ $car->fuel_type == 'petrol' ? 'selected' : '' }}>Petrol</option>
                        <option value="diesel" {{ $car->fuel_type == 'diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="hybrid" {{ $car->fuel_type == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        <option value="electric" {{ $car->fuel_type == 'electric' ? 'selected' : '' }}>Electric</option>
                    </select>
                    @error('fuel_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="available" {{ $car->status == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="booked" {{ $car->status == 'booked' ? 'selected' : '' }}>Booked</option>
                        <option value="maintenance" {{ $car->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <input type="text" name="location" value="{{ $car->location ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., Nairobi">
                    @error('location')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Chassis Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Chassis Number</label>
                    <input type="text" name="chassis_number" value="{{ $car->chassis_number ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., 1HGBH41JXMN109186">
                    @error('chassis_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Image Display -->
                @if($car->image_url)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Image</label>
                    <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="h-20 w-20 object-cover rounded-lg border border-gray-300">
                    <p class="mt-1 text-xs text-gray-500">Current image will be kept unless new one is uploaded</p>
                </div>
                @endif

                <!-- Car Image -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Car Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Leave empty to keep current image. Allowed formats: JPEG, PNG, JPG, GIF. Max size: 2MB</p>
                </div>

                <!-- Image URL (for external URLs) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Image URL (optional)</label>
                    <input type="url" name="image_url" value="{{ $car->image_url ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://example.com/car-image.jpg">
                    @error('image_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Use this for external image URLs (e.g., Cloudinary)</p>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter car description, features, specifications, etc.">{{ $car->description ?? '' }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="/admin/cars" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Car
                </button>
            </div>
        </form>
    </div>

<script>
// Auto-formatting functions (same as create form)
function formatPrice(input) {
    let value = input.value.replace(/[^\d.]/g, '');
    let parts = value.split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    if (parts.length > 1) {
        parts[1] = parts[1].substring(0, 2);
    }
    input.value = parts.join('.');
    document.getElementById('pricePerDayRaw').value = value.replace(/[^\d.]/g, '');
}

function formatMileage(input) {
    let value = input.value.replace(/[^\d]/g, '');
    input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('mileageRaw').value = value.replace(/[^\d]/g, '');
}

function formatPlateNumber(input) {
    let value = input.value.toUpperCase().replace(/[^A-Z0-9\s]/g, '');
    let formatted = value;
    
    // Auto-format: KAB 123C format
    if (value.length > 0) {
        let letters = value.replace(/[^A-Z]/g, '');
        let numbers = value.replace(/[^0-9]/g, '');
        
        if (letters.length >= 3 && numbers.length >= 3) {
            formatted = letters.substring(0, 3) + ' ' + numbers.substring(0, 3) + letters.substring(3, 4);
        } else if (letters.length >= 3 && numbers.length > 0) {
            formatted = letters.substring(0, 3) + ' ' + numbers;
        } else {
            formatted = value;
        }
    }
    
    input.value = formatted;
    
    // Prevent typing beyond max length
    if (formatted.length >= 10) {
        input.value = formatted.substring(0, 10);
    }
}

// Add event listeners for formatting
document.getElementById('pricePerDay').addEventListener('input', function() {
    formatPrice(this);
});

document.getElementById('mileage').addEventListener('input', function() {
    formatMileage(this);
});

document.getElementById('plateNumber').addEventListener('input', function() {
    formatPlateNumber(this);
});

document.getElementById('carEditForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="inline-flex items-center"><svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>';
    
    // Create FormData for file upload
    const formData = new FormData(form);
    
    // Submit via fetch to handle file uploads properly
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message || 'Car updated successfully!',
                showConfirmButton: true,
                confirmButtonColor: '#10b981',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                window.location.href = data.redirect || '/admin/cars';
            });
        } else {
            // Handle validation errors
            let errorMessage = data.message || 'Please check the form for errors.';
            
            if (data.errors) {
                const errorMessages = Object.values(data.errors).flat();
                errorMessage = errorMessages.join('\n');
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: errorMessage,
                showConfirmButton: true,
                confirmButtonColor: '#dc2626'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // Fallback to normal form submission if fetch fails
        form.submit();
    })
    .finally(() => {
        // Reset button state
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>
</x-admin-layout>

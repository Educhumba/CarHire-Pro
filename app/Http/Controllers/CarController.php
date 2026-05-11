<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;


class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Car::where('status', 'available');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Brand filter
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // Type filter (assuming it maps to some description or we can add a 'type' field if needed, 
        // but for now let's use brand or name keywords if no explicit field exists)
        // Actually, looking at the previous cards, we used $car->type ?? '5 Seats'.
        // Let's assume there might be a type field or we just filter by keywords for now if it doesn't exist.
        if ($request->filled('type')) {
            $type = $request->type;
            if ($type === 'economy') {
                $query->where('price_per_day', '<', 5000);
            } elseif ($type === 'luxury') {
                $query->where('price_per_day', '>=', 10000);
            } elseif ($type === 'suv') {
                $query->where(function($q) {
                    $q->where('model', 'like', '%SUV%')
                      ->orWhere('brand', 'like', '%Jeep%')
                      ->orWhere('description', 'like', '%SUV%');
                });
            }
        }

        $cars = $query->latest()->get();
        
        // Get unique values for filters
        $brands = Car::distinct('brand')->pluck('brand')->sort()->values();
        
        return view('website.cars.index', compact('cars', 'brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        try {
            // 1. VALIDATION
            $validated = $request->validate([
                'name' => 'required|string',
                'brand' => 'required|string',
                'model' => 'required|string',
                'year' => 'required|digits:4|integer|min:2010|max:' . date('Y'),

                'plate_number' => [
                    'required',
                    'string',
                    'unique:cars,plate_number'
                ],

                'mileage_raw' => 'nullable|integer|min:0',
                'price_per_day_raw' => 'required|numeric|min:0',

                'transmission' => 'required|in:automatic,manual',
                'fuel_type' => 'required|in:petrol,diesel,hybrid,electric',
                'status' => 'nullable|in:available,booked,maintenance',

                'chassis_number' => 'nullable|string',
                'location' => 'nullable|string',
                'description' => 'nullable|string',
                'image_url' => 'nullable|url',

                'image' => 'nullable|image|max:2048',
            ]);

            // 2. HANDLE IMAGE UPLOAD
            $uploadedFileUrl = null;
            if ($request->hasFile('image')) {
                try {
                    $cloudinary = new \Cloudinary\Cloudinary([
                        'cloud' => [
                            'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                            'api_key'    => env('CLOUDINARY_API_KEY'),
                            'api_secret' => env('CLOUDINARY_API_SECRET'),
                        ],
                        'url' => [
                            'secure' => true
                        ]
                    ]);

                    $uploadedFileUrl = $cloudinary->uploadApi()->upload(
                        $request->file('image')->getRealPath(),
                        [
                            'folder' => 'carhire/cars'
                        ]
                    )['secure_url'];
                } catch (\Exception $e) {
                    return back()->with('error', 'Failed to upload image: ' . $e->getMessage())->withInput();
                }
            } elseif (!empty($validated['image_url'])) {
                $uploadedFileUrl = $validated['image_url'];
            }

            // 3. SAVE TO DATABASE
            $carData = [
                'name' => $validated['name'],
                'brand' => $validated['brand'],
                'model' => $validated['model'],
                'year' => $validated['year'],
                'plate_number' => strtoupper($validated['plate_number']),
                'mileage' => $validated['mileage_raw'] ?? 0,
                'price_per_day' => $validated['price_per_day_raw'],
                'transmission' => $validated['transmission'],
                'fuel_type' => $validated['fuel_type'],
                'status' => $validated['status'] ?? 'available',
                'chassis_number' => $validated['chassis_number'],
                'location' => $validated['location'],
                'description' => $validated['description'],
            ];

            if ($uploadedFileUrl) {
                $carData['image_url'] = $uploadedFileUrl;
            }

            $car = Car::create($carData);

            // 4. REDIRECT WITH SUCCESS
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Car added successfully!',
                    'redirect' => '/admin/cars'
                ]);
            }
            return redirect('/admin/cars')->with('success', 'Car added successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to add car: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Failed to add car: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        // Fetch up to 3 available related cars (same brand preferred)
        $relatedCars = Car::where('brand', $car->brand)
            ->where('id', '!=', $car->id)
            ->where('status', 'available')
            ->take(3)
            ->get();
            
        if ($relatedCars->count() < 3) {
            $moreRelated = Car::where('id', '!=', $car->id)
                ->whereNotIn('id', $relatedCars->pluck('id'))
                ->where('status', 'available')
                ->take(3 - $relatedCars->count())
                ->get();
            $relatedCars = $relatedCars->concat($moreRelated);
        }

        return view('website.cars.show', compact('car', 'relatedCars'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        try {
            // 1. VALIDATION
            $validated = $request->validate([
                'name' => 'required|string',
                'brand' => 'required|string',
                'model' => 'required|string',
                'year' => 'required|digits:4|integer|min:2010|max:' . date('Y'),

                'plate_number' => [
                    'required',
                    'string',
                    'unique:cars,plate_number,' . $car->id
                ],

                'mileage_raw' => 'nullable|integer|min:0',
                'price_per_day_raw' => 'required|numeric|min:0',

                'transmission' => 'required|in:automatic,manual',
                'fuel_type' => 'required|in:petrol,diesel,hybrid,electric',
                'status' => 'nullable|in:available,booked,maintenance',

                'chassis_number' => 'nullable|string',
                'location' => 'nullable|string',
                'description' => 'nullable|string',
                'image_url' => 'nullable|url',

                'image' => 'nullable|image|max:2048',
            ]);

            // 2. HANDLE IMAGE UPLOAD
            $uploadedFileUrl = $car->image_url; // Keep existing image by default
            if ($request->hasFile('image')) {
                try {
                    $cloudinary = new \Cloudinary\Cloudinary([
                        'cloud' => [
                            'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                            'api_key'    => env('CLOUDINARY_API_KEY'),
                            'api_secret' => env('CLOUDINARY_API_SECRET'),
                        ],
                        'url' => [
                            'secure' => true
                        ]
                    ]);

                    $uploadedFileUrl = $cloudinary->uploadApi()->upload(
                        $request->file('image')->getRealPath(),
                        [
                            'folder' => 'carhire/cars'
                        ]
                    )['secure_url'];
                } catch (\Exception $e) {
                    return back()->with('error', 'Failed to upload image: ' . $e->getMessage())->withInput();
                }
            } elseif (!empty($validated['image_url'])) {
                $uploadedFileUrl = $validated['image_url'];
            }

            // 3. UPDATE DATABASE
            $carData = [
                'name' => $validated['name'],
                'brand' => $validated['brand'],
                'model' => $validated['model'],
                'year' => $validated['year'],
                'plate_number' => strtoupper($validated['plate_number']),
                'mileage' => $validated['mileage_raw'] ?? 0,
                'price_per_day' => $validated['price_per_day_raw'],
                'transmission' => $validated['transmission'],
                'fuel_type' => $validated['fuel_type'],
                'status' => $validated['status'] ?? $car->status,
                'chassis_number' => $validated['chassis_number'],
                'location' => $validated['location'],
                'description' => $validated['description'],
            ];

            if ($uploadedFileUrl) {
                $carData['image_url'] = $uploadedFileUrl;
            }

            $car->update($carData);

            // 4. REDIRECT WITH SUCCESS
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Car updated successfully!',
                    'redirect' => '/admin/cars'
                ]);
            }
            return redirect('/admin/cars')->with('success', 'Car updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update car: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Failed to update car: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Admin car index - show all cars to admin
     */
    public function adminIndex()
    {
        $cars = Car::latest()->get();
        return view('admin.cars.index', compact('cars'));
    }

    /**
     * Admin car show - show car details to admin
     */
    public function adminShow(Car $car)
    {
        return view('admin.cars.show', compact('car'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        //
    }
}

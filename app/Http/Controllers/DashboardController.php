<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('car')
            ->latest()
            ->get();

        $totalSpent = $bookings->sum('total_amount');

        return view('website.bookings.index', compact('bookings', 'totalSpent'));
    }

    public function adminDashboard()
    {
        $bookings = Booking::with(['user', 'car'])->latest()->get();

        $totalBookings = $bookings->count();
        $totalRevenue = $bookings->sum('total_amount');

        $pending = Booking::where('status', 'pending')->count();

        return view('dashboard.admin', compact(
            'bookings',
            'totalBookings',
            'totalRevenue',
            'pending'
        ));
    }

    public function adminCars()
    {
        $cars = Car::latest()->get();
        return view('admin.cars.index', compact('cars'));
    }

    public function adminBookings()
    {
        $bookings = Booking::with(['user', 'car'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function adminUsers()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function adminReports()
    {
        return view('admin.reports.index');
    }

    public function adminSettings()
    {
        return view('admin.settings.index');
    }

    // Resource controller methods for admin routes
    public function index()
    {
        // Determine which resource is being requested based on the route name
        $routeName = request()->route()->getName();
        
        if (str_contains($routeName, 'admin.cars')) {
            return $this->adminCars();
        } elseif (str_contains($routeName, 'admin.bookings')) {
            return $this->adminBookings();
        } elseif (str_contains($routeName, 'admin.users')) {
            return $this->adminUsers();
        }
        
        // Default fallback
        return redirect('/admin/dashboard');
    }

    // CRUD methods
    public function create()
    {
        $routeName = request()->route()->getName();
        
        if (str_contains($routeName, 'admin.cars')) {
            return view('admin.cars.create');
        } elseif (str_contains($routeName, 'admin.bookings')) {
            return view('admin.bookings.create');
        } elseif (str_contains($routeName, 'admin.users')) {
            return view('admin.users.create');
        } elseif (str_contains($routeName, 'admin.settings')) {
            return view('admin.settings.create');
        } elseif (str_contains($routeName, 'admin.reports')) {
            return view('admin.reports.create');
        }
        
        // Default fallback
        return redirect('/admin/dashboard');
    }

    public function store(Request $request)
    {
        $routeName = request()->route()->getName();
        
        if (str_contains($routeName, 'admin.cars')) {
            return $this->storeCar($request);
        } elseif (str_contains($routeName, 'admin.bookings')) {
            return $this->storeBooking($request);
        } elseif (str_contains($routeName, 'admin.users')) {
            return $this->storeUser($request);
        }
    }

    public function show($id)
    {
        $routeName = request()->route()->getName();
        
        if (str_contains($routeName, 'admin.cars')) {
            $car = Car::findOrFail($id);
            return view('admin.cars.show', compact('car'));
        } elseif (str_contains($routeName, 'admin.bookings')) {
            $booking = Booking::with(['user', 'car'])->findOrFail($id);
            return view('admin.bookings.show', compact('booking'));
        } elseif (str_contains($routeName, 'admin.users')) {
            $user = User::findOrFail($id);
            return view('admin.users.show', compact('user'));
        }
    }

    public function edit($id)
    {
        $routeName = request()->route()->getName();
        
        if (str_contains($routeName, 'admin.cars')) {
            $car = Car::findOrFail($id);
            return view('admin.cars.edit', compact('car'));
        } elseif (str_contains($routeName, 'admin.bookings')) {
            $booking = Booking::with(['user', 'car'])->findOrFail($id);
            return view('admin.bookings.edit', compact('booking'));
        } elseif (str_contains($routeName, 'admin.users')) {
            $user = User::findOrFail($id);
            return view('admin.users.edit', compact('user'));
        }
    }

    public function update(Request $request, $id)
    {
        $routeName = request()->route()->getName();
        
        if (str_contains($routeName, 'admin.cars')) {
            return $this->updateCar($request, $id);
        } elseif (str_contains($routeName, 'admin.bookings')) {
            return $this->updateBooking($request, $id);
        } elseif (str_contains($routeName, 'admin.users')) {
            return $this->updateUser($request, $id);
        }
    }

    public function destroy($id)
    {
        $routeName = request()->route()->getName();
        
        if (str_contains($routeName, 'admin.cars')) {
            $car = Car::findOrFail($id);
            $car->delete();
            return redirect()->route('admin.cars.index')->with('success', 'Car deleted successfully');
        } elseif (str_contains($routeName, 'admin.bookings')) {
            $booking = Booking::findOrFail($id);
            $booking->delete();
            return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted successfully');
        } elseif (str_contains($routeName, 'admin.users')) {
            $user = User::findOrFail($id);
            $user->delete();
            return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
        }
    }

    // Specific CRUD methods for each resource
    private function storeCar(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        Car::create($validated);
        return redirect()->route('admin.cars.index')->with('success', 'Car created successfully');
    }

    private function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'total_amount' => 'required|numeric|min:0'
        ]);

        Booking::create($validated);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking created successfully');
    }

    private function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin'
        ]);

        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);
        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    private function updateCar(Request $request, $id)
    {
        $car = Car::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $car->update($validated);
        return redirect()->route('admin.cars.index')->with('success', 'Car updated successfully');
    }

    private function updateBooking(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $booking->update($validated);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated successfully');
    }

    private function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required|in:user,admin'
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($request->password);
        }

        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function cars()
    {
        return $this->adminCars();
    }

    public function bookings()
    {
        return $this->adminBookings();
    }

    public function users()
    {
        return $this->adminUsers();
    }

    // Settings CRUD methods
    public function settingsIndex()
    {
        // For demo purposes, return some sample settings
        $settings = [
            (object) ['key' => 'app.name', 'value' => config('app.name'), 'description' => 'Application name'],
            (object) ['key' => 'mail.default_from', 'value' => config('mail.default_from'), 'description' => 'Default email sender'],
            (object) ['key' => 'app.timezone', 'value' => config('app.timezone'), 'description' => 'Application timezone'],
            (object) ['key' => 'services.default_currency', 'value' => config('services.default_currency', 'KES'), 'description' => 'Default currency'],
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function settingsCreate()
    {
        return view('admin.settings.create');
    }

    public function settingsStore(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string|max:255',
            'value' => 'required|string',
            'description' => 'nullable|string'
        ]);

        // In a real app, you would store this in database
        // For demo, just redirect with success message
        return redirect()->route('admin.settings.index')->with('success', 'Setting created successfully');
    }

    public function settingsShow($key)
    {
        // Find the setting by key
        $settings = [
            (object) ['key' => 'app.name', 'value' => config('app.name'), 'description' => 'Application name'],
            (object) ['key' => 'mail.default_from', 'value' => config('mail.default_from'), 'description' => 'Default email sender'],
            (object) ['key' => 'app.timezone', 'value' => config('app.timezone'), 'description' => 'Application timezone'],
            (object) ['key' => 'services.default_currency', 'value' => config('services.default_currency', 'KES'), 'description' => 'Default currency'],
        ];

        $setting = collect($settings)->firstWhere('key', $key);

        return view('admin.settings.show', [
            'key' => $key,
            'reportName' => $setting->key,
            'reportType' => 'configuration',
            'dateRange' => 'Current',
            'generated' => now()->format('M d, Y H:i'),
            'updated' => now()->format('M d, Y H:i'),
            'description' => $setting->description,
            'value' => $setting->value
        ]);
    }

    public function settingsEdit($key)
    {
        // Find the setting by key
        $settings = [
            (object) ['key' => 'app.name', 'value' => config('app.name'), 'description' => 'Application name'],
            (object) ['key' => 'mail.default_from', 'value' => config('mail.default_from'), 'description' => 'Default email sender'],
            (object) ['key' => 'app.timezone', 'value' => config('app.timezone'), 'description' => 'Application timezone'],
            (object) ['key' => 'services.default_currency', 'value' => config('services.default_currency', 'KES'), 'description' => 'Default currency'],
        ];

        $setting = collect($settings)->firstWhere('key', $key);

        return view('admin.settings.edit', [
            'key' => $key,
            'reportName' => $setting->key,
            'reportType' => 'configuration',
            'dateRange' => 'Current',
            'generated' => now()->format('M d, Y H:i'),
            'updated' => now()->format('M d, Y H:i'),
            'description' => $setting->description,
            'value' => $setting->value
        ]);
    }

    public function settingsUpdate(Request $request, $key)
    {
        $validated = $request->validate([
            'value' => 'required|string',
            'description' => 'nullable|string'
        ]);

        // In a real app, you would update this in database
        // For demo, just redirect with success message
        return redirect()->route('admin.settings.index')->with('success', 'Setting updated successfully');
    }

    public function settingsDestroy($key)
    {
        // In a real app, you would delete this from database
        // For demo, just redirect with success message
        return redirect()->route('admin.settings.index')->with('success', 'Setting deleted successfully');
    }

    // Reports CRUD methods
    public function reportsIndex()
    {
        // For demo purposes, return some sample reports
        $reports = [
            (object) ['id' => 'monthly-bookings', 'name' => 'Monthly Bookings Report', 'type' => 'Analytics', 'generated' => now()->format('M d, Y'), 'size' => '2.5MB'],
            (object) ['id' => 'revenue', 'name' => 'Revenue Report', 'type' => 'Financial', 'generated' => now()->format('M d, Y'), 'size' => '1.8MB'],
            (object) ['id' => 'user-activity', 'name' => 'User Activity Report', 'type' => 'Activity', 'generated' => now()->format('M d, Y'), 'size' => '3.2MB'],
            (object) ['id' => 'car-utilization', 'name' => 'Car Utilization Report', 'type' => 'Utilization', 'generated' => now()->format('M d, Y'), 'size' => '1.5MB'],
        ];

        return view('admin.reports.index', compact('reports'));
    }

    public function reportsCreate()
    {
        return view('admin.reports.create');
    }

    public function reportsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:analytics,financial,activity,utilization,custom',
            'date_range' => 'required|in:today,week,month,quarter,year,custom',
            'export_format' => 'required|in:pdf,excel,csv',
            'description' => 'nullable|string'
        ]);

        // In a real app, you would store this in database and generate the report
        // For demo, just redirect with success message
        return redirect()->route('admin.reports.index')->with('success', 'Report created successfully');
    }

    public function reportsShow($reportId)
    {
        // Find the report by ID
        $reports = [
            (object) ['id' => 'monthly-bookings', 'name' => 'Monthly Bookings Report', 'type' => 'Analytics', 'generated' => now()->format('M d, Y'), 'size' => '2.5MB'],
            (object) ['id' => 'revenue', 'name' => 'Revenue Report', 'type' => 'Financial', 'generated' => now()->format('M d, Y'), 'size' => '1.8MB'],
            (object) ['id' => 'user-activity', 'name' => 'User Activity Report', 'type' => 'Activity', 'generated' => now()->format('M d, Y'), 'size' => '3.2MB'],
            (object) ['id' => 'car-utilization', 'name' => 'Car Utilization Report', 'type' => 'Utilization', 'generated' => now()->format('M d, Y'), 'size' => '1.5MB'],
        ];

        $report = collect($reports)->firstWhere('id', $reportId);

        return view('admin.reports.show', [
            'reportId' => $reportId,
            'reportName' => $report->name,
            'reportType' => $report->type,
            'dateRange' => 'This Month',
            'generated' => $report->generated,
            'updated' => $report->generated,
            'description' => 'Monthly report showing booking trends and analytics'
        ]);
    }

    public function reportsEdit($reportId)
    {
        // Find the report by ID
        $reports = [
            (object) ['id' => 'monthly-bookings', 'name' => 'Monthly Bookings Report', 'type' => 'Analytics', 'generated' => now()->format('M d, Y'), 'size' => '2.5MB'],
            (object) ['id' => 'revenue', 'name' => 'Revenue Report', 'type' => 'Financial', 'generated' => now()->format('M d, Y'), 'size' => '1.8MB'],
            (object) ['id' => 'user-activity', 'name' => 'User Activity Report', 'type' => 'Activity', 'generated' => now()->format('M d, Y'), 'size' => '3.2MB'],
            (object) ['id' => 'car-utilization', 'name' => 'Car Utilization Report', 'type' => 'Utilization', 'generated' => now()->format('M d, Y'), 'size' => '1.5MB'],
        ];

        $report = collect($reports)->firstWhere('id', $reportId);

        return view('admin.reports.edit', [
            'reportId' => $reportId,
            'reportName' => $report->name,
            'reportType' => $report->type,
            'dateRange' => 'This Month',
            'generated' => $report->generated,
            'updated' => $report->generated,
            'description' => 'Monthly report showing booking trends and analytics'
        ]);
    }

    public function reportsUpdate(Request $request, $reportId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:analytics,financial,activity,utilization,custom',
            'date_range' => 'required|in:today,week,month,quarter,year,custom',
            'export_format' => 'required|in:pdf,excel,csv',
            'description' => 'nullable|string'
        ]);

        // In a real app, you would update this in database and regenerate the report
        // For demo, just redirect with success message
        return redirect()->route('admin.reports.index')->with('success', 'Report updated successfully');
    }

    public function reportsDestroy($reportId)
    {
        // In a real app, you would delete this from database
        // For demo, just redirect with success message
        return redirect()->route('admin.reports.index')->with('success', 'Report deleted successfully');
    }
}
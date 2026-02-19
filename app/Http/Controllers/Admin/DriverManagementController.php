<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DriverManagementController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'license_number' => 'required|string|unique:drivers',
            'vehicle_type' => 'required|in:motor,mobil',
            'vehicle_brand' => 'nullable|string',
            'vehicle_number' => 'nullable|string',
            'vehicle_color' => 'nullable|string',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'driver',
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'is_active' => true,
        ]);

        // Create driver profile
        Driver::create([
            'user_id' => $user->id,
            'license_number' => $request->license_number,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_brand' => $request->vehicle_brand,
            'vehicle_number' => $request->vehicle_number,
            'vehicle_color' => $request->vehicle_color,
            'status' => 'offline',
            'is_verified' => $request->has('is_verified'),
            'is_active' => true,
        ]);

        return redirect()->route('admin.drivers.index')->with('success', 'Driver berhasil ditambahkan!');
    }

    public function edit(Driver $driver)
    {
        $driver->load('user');
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $driver->user_id,
            'password' => 'nullable|string|min:8',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'license_number' => 'required|string|unique:drivers,license_number,' . $driver->id,
            'vehicle_type' => 'required|in:motor,mobil',
            'vehicle_brand' => 'nullable|string',
            'vehicle_number' => 'nullable|string',
            'vehicle_color' => 'nullable|string',
        ]);

        // Update user
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $driver->user->update($userData);

        // Update driver profile
        $driver->update([
            'license_number' => $request->license_number,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_brand' => $request->vehicle_brand,
            'vehicle_number' => $request->vehicle_number,
            'vehicle_color' => $request->vehicle_color,
            'is_verified' => $request->has('is_verified'),
        ]);

        return redirect()->route('admin.drivers.index')->with('success', 'Data driver berhasil diperbarui!');
    }

    public function destroy(Driver $driver)
    {
        $driver->user->delete();
        $driver->delete();

        return redirect()->route('admin.drivers.index')->with('success', 'Driver berhasil dihapus!');
    }

    public function toggleStatus(Driver $driver)
    {
        $driver->update([
            'is_active' => !$driver->is_active
        ]);

        $status = $driver->is_active ? 'aktif' : 'non-aktif';
        return redirect()->back()->with('success', 'Status driver berhasil diubah menjadi ' . $status);
    }
}

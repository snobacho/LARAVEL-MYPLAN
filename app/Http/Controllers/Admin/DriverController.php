<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        // მხოლოდ მძღოლები
        $drivers = User::where('role', 'driver')->get();
        return view('admin.drivers.index', compact('drivers'));
    }

    public function edit(User $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, User $driver)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email',
            'phone'       => 'nullable|string',
            'car_model'   => 'nullable|string',
            'car_photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'license_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // თუ ატვირთა მანქანის ფოტო
        if ($request->hasFile('car_photo')) {
            $data['car_photo'] = $request->file('car_photo')->store('drivers/cars', 'public');
        }

        // თუ ატვირთა ლიცენზიის ფოტო
        if ($request->hasFile('license_photo')) {
            $data['license_photo'] = $request->file('license_photo')->store('drivers/licenses', 'public');
        }

        $driver->update($data);

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver updated successfully');
    }

    public function destroy(User $driver)
    {
        $driver->delete();
        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver deleted');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\Service;
use App\Models\RCCDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $query = Service::query();

        if ($search) {
            $query->where('service_name', 'like', '%' . $search . '%');
        }

        if ($request->ajax()) {
            $services = $query->get();
            return response()->json($services);
        }

        $services = $query->orderBy('service_name', 'asc')->paginate($perPage);
        return view('admin.side-bar.services', compact('services'));
    }

    public function store(Request $request)
    {
        $rules = [
            'service_name' => 'required|string|max:50',
            'description' => 'required|string',
            'price_description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ];

        $attributes = [
            'service_name' => 'service name',
            'price_description' => 'service price description',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $imageName = null;
            if ($request->hasFile('image')) {
                $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('images/services'), $imageName);
            }

            // Create the service with the current date
            Service::create([
                'service_name' => $request->input('service_name'),
                'description' => $request->input('description'),
                'price_description' => $request->input('price_description'),
                'image' => $imageName,
            ]);

            return redirect()
                ->route('admin.services.index')
                ->with('success', 'Service added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'service_name' => 'required|string|max:50',
            'description' => 'required|string',
            'price_description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ];

        $attributes = [
            'service_name' => 'service name',
            'price_description' => 'service price description',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $service = Service::findOrFail($id);

            $imageName = $service->image;
            if ($request->hasFile('image')) {
                if ($imageName && file_exists(public_path('images/services/' . $imageName))) {
                    unlink(public_path('images/services/' . $imageName));
                }
                $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('images/services'), $imageName);
            }

            // Update the service
            $service->update([
                'service_name' => $request->input('service_name'),
                'description' => $request->input('description'),
                'price_description' => $request->input('price_description'),
                'image' => $imageName,
            ]);

            return redirect()
                ->route('admin.services.index')
                ->with('success', 'Service updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function destroy($id)
    {
        try {
            $service = Service::findOrFail($id);
            if ($service->image && file_exists(public_path('images/services/' . $service->image))) {
                unlink(public_path('images/services/' . $service->image));
            }

            $service->delete();

            return redirect()
                ->route('admin.services.index')
                ->with('success', 'Service deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function availableServices()
    {
        $services = Service::all();
        $details = RCCDetail::first();
        //For notification
        $rents = collect();
        $unreadNotifications = 0;
        if (Auth::check()) {
            $rents = Rent::whereHas('deceased', function ($query) {
                $query->where('user_id', Auth::id());
            })
                ->with('deceased')
                ->whereIn('notif', ['2', '1'])
                ->get();
            $unreadNotifications = $rents->where('notif', '2')->count();
        }
        return view('layouts.navigation.cemetery-info.available-services', compact('services', 'details', 'rents', 'unreadNotifications'));
    }
}
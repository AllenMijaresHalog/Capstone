<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\Rent;
use App\Models\RCCDetail;
use Illuminate\Http\Request;
use App\Models\BasicSubscription;
use App\Models\PremiumSubscription;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BasicSubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $this->check_all_basicsubscriptions();
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $query = BasicSubscription::query();

        if ($search) {
            $query->where('funeral_name', 'like', '%' . $search . '%');
        }

        if ($request->ajax()) {
            $basic = $query->get();
            return response()->json($basic);
        }

        $basic = $query->orderBy('funeral_name', 'asc')->paginate($perPage);
        return view('admin.side-bar.basic-subscription', compact('basic'));
    }
    public function store(Request $request)
    {
        $rules = [
            'funeral_name' => 'required|string|max:50',
            'status' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'duration' => 'required|numeric|max:20',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'location' => 'required|string|max:100',
            'email' => 'required|email|max:50',
            'phone_number' => 'required|string|max:20',
            'fb_page' => 'required|url|max:100',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'reciever_name' => 'required|string|max:50',
        ];
        $attributes = [
            'funeral_name' => 'funeral name',
            'start_date' => 'subscription start date',
            'end_date' => 'subscription end date',
            'duration' => 'subscription duration',
            'location' => 'funeral location',
            'email' => 'funeral email',
            'phone_number' => 'funeral phone number',
            'fb_page' => 'funeral facebook page',
            'payment_date' => 'payment date',
            'reciever_name' => 'payment reciever',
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
                $request->file('image')->move(public_path('images/basic'), $imageName);
            }

            BasicSubscription::create([
                'funeral_name' => $request->input('funeral_name'),
                'status' => $request->input('status'),
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date'),
                'duration' => $request->input('duration'),
                'image' => $imageName,
                'location' => $request->input('location'),
                'email' => $request->input('email'),
                'phone_number' => $request->input('phone_number'),
                'fb_page' => $request->input('fb_page'),
                'amount' => $request->input('amount'),
                'payment_date' => $request->input('payment_date'),
                'reciever_name' => $request->input('reciever_name'),
            ]);

            return redirect()
                ->route('admin.basic.index')
                ->with('success', 'Baisc Subscription added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function update(Request $request, $id)
    {
        $rules = [
            'funeral_name' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'location' => 'required|string|max:100',
            'email' => 'required|email|max:50',
            'phone_number' => 'required|string|max:20',
            'fb_page' => 'required|url|max:100',
        ];
        $attributes = [
            'funeral_name' => 'funeral name',
            'location' => 'funeral location',
            'email' => 'funeral email',
            'phone_number' => 'funeral phone number',
            'fb_page' => 'funeral facebook page',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $basic = BasicSubscription::findOrFail($id);

            // Handle Image Upload
            $imageName = $basic->image;
            if ($request->hasFile('image')) {
                if ($imageName && file_exists(public_path('images/basic/' . $imageName))) {
                    unlink(public_path('images/basic/' . $imageName));
                }
                $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('images/basic'), $imageName);
            }

            // Update the service
            $basic->update([
                'funeral_name' => $request->input('funeral_name'),
                'image' => $imageName,
                'location' => $request->input('location'),
                'email' => $request->input('email'),
                'phone_number' => $request->input('phone_number'),
                'fb_page' => $request->input('fb_page'),
            ]);

            return redirect()
                ->route('admin.basic.index')
                ->with('success', 'Basic Subscription updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function basicrenew(Request $request, $id)
    {
        $rules = [
            'status' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'duration' => 'required|numeric|max:20',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'reciever_name' => 'required|string|max:50',
        ];
        $attributes = [
            'start_date' => 'subscription start date',
            'end_date' => 'subscription end date',
            'duration' => 'subscription duration',
            'payment_date' => 'payment date',
            'reciever_name' => 'payment reciever',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $basic = BasicSubscription::findOrFail($id);

            // Update the service
            $basic->update([
                'status' => $request->input('status'),
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date'),
                'duration' => $request->input('duration'),
                'amount' => $request->input('amount'),
                'payment_date' => $request->input('payment_date'),
                'reciever_name' => $request->input('reciever_name'),
            ]);

            return redirect()
                ->route('admin.basic.index')
                ->with('success', 'Basic subscription has been successfully renewed');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function premiumrenew(Request $request, $id)
    {
        $rules = [
            'status' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'duration' => 'required|numeric|max:20',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'reciever_name' => 'required|string|max:50',
        ];
        $attributes = [
            'start_date' => 'subscription start date',
            'end_date' => 'subscription end date',
            'duration' => 'subscription duration',
            'payment_date' => 'payment date',
            'reciever_name' => 'payment reciever',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $premium = PremiumSubscription::findOrFail($id);

            // Update the service
            $premium->update([
                'status' => $request->input('status'),
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date'),
                'duration' => $request->input('duration'),
                'amount' => $request->input('amount'),
                'payment_date' => $request->input('payment_date'),
                'reciever_name' => $request->input('reciever_name'),
            ]);

            return redirect()
                ->route('admin.premium.index')
                ->with('success', 'Premium subscription has been successfully renewed');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function availableServices()
    {
        $this->check_all_basicsubscriptions();
        $basic = BasicSubscription::where('status', 'subscribed')->get();
        $details = RCCDetail::first();
        // Initialize rents and unread notifications
        $rents = collect();
        $unreadNotifications = 0;

        // Retrieve rents connected to the user with their deceased details if the user is logged in
        if (Auth::check()) {
            $rents = Rent::whereHas('deceased', function ($query) {
                $query->where('user_id', Auth::id());
            })
                ->with('deceased')
                ->whereIn('notif', ['2', '1'])
                ->get();

            $unreadNotifications = $rents->where('notif', '2')->count();
        }
        return view('layouts.navigation.services.funeral-list', compact('basic', 'details', 'rents', 'unreadNotifications'));
    }
    public function check_all_basicsubscriptions()
    {
        $current_date = new DateTime();
        $subscriptions = BasicSubscription::all(['id', 'end_date']);

        $expired_ids = [];
        $active_ids = [];

        foreach ($subscriptions as $subscription) {
            $end_date = new DateTime($subscription->end_date);
            if ($current_date > $end_date) {
                $expired_ids[] = $subscription->id;
            } else {
                $active_ids[] = $subscription->id;
            }
        }

        if (!empty($expired_ids)) {
            BasicSubscription::whereIn('id', $expired_ids)->update(['status' => 'expired']);
        }

        if (!empty($active_ids)) {
            BasicSubscription::whereIn('id', $active_ids)->update(['status' => 'subscribed']);
        }
    }
}
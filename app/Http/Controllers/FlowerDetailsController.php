<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\Rent;
use App\Models\User;
use App\Models\order;
use App\Models\Flower;
use App\Models\Deceased;
use App\Models\RCCDetail;
use App\Models\FlowerShop;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\PaymentDetails;
use App\Models\PremiumSubscription;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FlowerDetailsController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $flowershop = FlowerShop::where('user_id', $userId)->first();
        $premium = PremiumSubscription::where('user_id', $userId)->first();
        return view('flowers.side-bar.details', compact('flowershop', 'premium'));
    }

    public function updateBasicDetails(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:50',
            'tagline' => 'nullable|string|max:255',
            'location' => 'required|string|max:100',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email|max:50',
            'fb_link' => 'nullable|url|max:100',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ];
        $attributes = [
            'phone_number' => 'phone number',
            'fb_link' => 'facebook page link',
            'image' => 'flower shop image',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $flowershop = Flowershop::firstOrNew(['user_id' => auth()->id()]);

            $flowershop->name = $request->input('name');
            $flowershop->tagline = $request->input('tagline');
            $flowershop->location = $request->input('location');
            $flowershop->phone_number = $request->input('phone_number');
            $flowershop->email = $request->input('email');
            $flowershop->fb_link = $request->input('fb_link');

            if ($request->hasFile('image')) {
                if ($flowershop->image && Storage::disk('public')->exists($flowershop->image)) {
                    Storage::disk('public')->delete($flowershop->image);
                }

                $filename = 'flowershop_' . time() . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->storeAs('flowershop_images', $filename, 'public');
                $flowershop->image = $path;
            }

            $flowershop->user_id = auth()->id();
            $flowershop->save();

            return redirect()
                ->route('flowershop.details')
                ->with('success', 'Flower Shop details updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function updateAdditionalDetails(Request $request)
    {
        $rules = [
            'service_hours' => 'nullable|string|max:255',
            'delivery_fee' => 'required|numeric|min:0',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer|min:0|max:3',
        ];

        $attributes = [
            'service_hours' => 'service hours',
            'delivery_fee' => 'delivery fee',
            'additional_images.*' => 'additional images',
            'remove_images' => 'images to remove',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $flowershop = Flowershop::firstOrNew(['user_id' => auth()->id()]);
            $additionalImages = $flowershop->additional_images ?? [];

            if ($request->has('remove_images')) {
                foreach ($request->input('remove_images') as $index) {
                    if (isset($additionalImages[$index])) {
                        Storage::disk('public')->delete($additionalImages[$index]);
                        unset($additionalImages[$index]);
                    }
                }
            }

            if ($request->hasFile('additional_images')) {
                foreach ($request->file('additional_images') as $index => $image) {
                    $filename = 'additional_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                    $path = $image->storeAs('flowershop_images', $filename, 'public');
                    $additionalImages[$index] = $path;
                }
            }

            $additionalImages = array_slice($additionalImages, 0, 4);

            $flowershop->additional_images = $additionalImages;
            $flowershop->service_hours = $request->input('service_hours') ?? $flowershop->service_hours;
            $flowershop->delivery_fee = $request->input('delivery_fee') ?? $flowershop->delivery_fee;
            $flowershop->user_id = auth()->id();
            $flowershop->save();

            return redirect()
                ->route('flowershop.details')
                ->with('success', 'Additional flowershop details updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function show()
    {
        $this->check_all_premiumsubscriptions();
        $flowerOwnerCount = User::where('role', 'Flower')
            ->where('status', 'Active')
            ->get();
        $flowerOwner = User::where('role', 'Flower')
            ->where('status', 'Active')
            ->count();
        $details = RCCDetail::first();
        $owner = $flowerOwnerCount->get(0);

        $datas = $flowerOwner ? FlowerShop::where('user_id', $owner->id)->get() : collect();
        $flowers = $flowerOwner
            ? PremiumSubscription::with('user')
                ->where('user_id', $owner->id)
                ->get()
            : collect();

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

        return view('layouts.navigation.services.flower-shop', compact('datas', 'flowerOwner', 'flowers', 'details', 'rents', 'unreadNotifications'));
    }
    public function showFlower()
    {
        $this->check_all_premiumsubscriptions();
        $flowerOwnerCount = User::where('role', 'Flower')
            ->where('status', 'Active')
            ->get();
        $flowerOwner = User::where('role', 'Flower')
            ->where('status', 'Active')
            ->count();
        $details = RCCDetail::first();
        $user = auth()->user();
        $deceaseds = $user->deceased ?? collect();
        $owner = $flowerOwnerCount->get(0);
        $flowers = Flower::where('user_id', $owner->id)
            ->orderBy('created_at', 'desc')
            ->get();
        $fdetails = FlowerShop::where('user_id', $owner->id)->first();
        $methods = PaymentMethod::whereHas('user', function ($query) {
            $query->where('role', 'Flower');
        })
            ->where('user_id', $owner->id)
            ->where('status', 'Active')
            ->get();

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
        return view('layouts.navigation.services.flowers', compact('flowers', 'fdetails', 'details', 'deceaseds', 'methods', 'rents', 'unreadNotifications'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'deceased' => 'required',
            'flower' => 'required',
            'contact_num' => 'required|string|max:20',
            'quantity' => 'required|numeric|min:1',
            'delivery_fee' => 'required|numeric',
            'total_fee' => 'required|numeric|min:0',
            'note' => 'nullable|string|max:255',
            'payment_method' => 'required|max:50',
            'number' => 'required|string|max:20',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sender_name' => 'nullable|string|max:50',
            'sender_num' => 'nullable|string|max:20',
            'amount' => 'required|numeric|min:0',
            'transaction_dt' => 'required',
            'transaction_rn' => 'nullable|string|max:100',
        ]);
        try {
            $imageName = null;
            if ($request->hasFile('image')) {
                $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('images/order'), $imageName);
            }

            $user = auth()->user();
            if (!$user) {
                return redirect()
                    ->route('login')
                    ->with('error', 'You must be logged in to place an order.');
            }

            $payment = PaymentDetails::create([
                'payment_method' => $request->payment_method,
                'number' => $request->number,
                'image' => $imageName,
                'sender_name' => $request->sender_name,
                'sender_num' => $request->sender_num,
                'amount' => $request->amount,
                'transaction_dt' => $request->transaction_dt,
                'transaction_rn' => $request->transaction_rn,
            ]);

            order::create([
                'user_id' => $user->id,
                'deceased_id' => $request->deceased,
                'flower_id' => $request->flower,
                'payment_id' => $payment->id,
                'contact_num' => $request->contact_num,
                'quantity' => $request->quantity,
                'delivery_fee' => $request->delivery_fee,
                'total_fee' => $request->total_fee,
                'note' => $request->note,
            ]);

            return redirect()
                ->route('flowers')
                ->with('success', 'Your order was placed successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function check_all_premiumsubscriptions()
    {
        $current_date = new DateTime();
        $subscriptions = PremiumSubscription::all(['id', 'end_date', 'user_id']);

        $expired_ids = [];
        $active_ids = [];
        $expired_user_ids = [];
        $active_user_ids = [];

        foreach ($subscriptions as $subscription) {
            $end_date = new DateTime($subscription->end_date);
            if ($current_date > $end_date) {
                $expired_ids[] = $subscription->id;
                $expired_user_ids[] = $subscription->user_id;
            } else {
                $active_ids[] = $subscription->id;
                $active_user_ids[] = $subscription->user_id;
            }
        }

        if (!empty($expired_ids)) {
            PremiumSubscription::whereIn('id', $expired_ids)->update(['status' => 'expired']);
        }
        if (!empty($active_ids)) {
            PremiumSubscription::whereIn('id', $active_ids)->update(['status' => 'subscribed']);
        }
        if (!empty($expired_user_ids)) {
            User::whereIn('id', $expired_user_ids)->update(['status' => 'Inactive']);
        }
        if (!empty($active_user_ids)) {
            User::whereIn('id', $active_user_ids)->update(['status' => 'Active']);
        }
    }
}
<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\Rent;
use App\Models\User;
use App\Models\CasketUrn;
use App\Models\RCCDetail;
use App\Models\FuneralHome;
use App\Models\FuneralRent;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\FuneralPurchase;
use App\Models\PremiumSubscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FuneralDetailsController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $funeralHome = FuneralHome::where('user_id', $userId)->first();
        $premium = PremiumSubscription::where('user_id', $userId)->first();
        return view('funeral.side-bar.details', compact('funeralHome', 'premium'));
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
            'image' => 'funeral home image',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $funeralHome = FuneralHome::firstOrNew(['user_id' => auth()->id()]);

            $funeralHome->name = $request->input('name');
            $funeralHome->tagline = $request->input('tagline');
            $funeralHome->location = $request->input('location');
            $funeralHome->phone_number = $request->input('phone_number');
            $funeralHome->email = $request->input('email');
            $funeralHome->fb_link = $request->input('fb_link');

            if ($request->hasFile('image')) {
                if ($funeralHome->image && Storage::disk('public')->exists($funeralHome->image)) {
                    Storage::disk('public')->delete($funeralHome->image);
                }

                $filename = 'funeral_home_' . time() . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->storeAs('funeral_home_images', $filename, 'public');
                $funeralHome->image = $path;
            }

            $funeralHome->user_id = auth()->id();

            $funeralHome->save();

            return redirect()
                ->route('funeral.details')
                ->with('success', 'Funeral home details updated successfully.');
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
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer|min:0|max:3',
        ];

        $attributes = [
            'service_hours' => 'service hours',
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
            $funeralHome = FuneralHome::firstOrNew(['user_id' => auth()->id()]);
            $additionalImages = $funeralHome->additional_images ?? [];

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
                    $path = $image->storeAs('funeral_home_images', $filename, 'public');
                    $additionalImages[$index] = $path;
                }
            }

            $additionalImages = array_values(array_slice($additionalImages, 0, 4));

            $funeralHome->additional_images = $additionalImages;
            $funeralHome->service_hours = $request->input('service_hours') ?? $funeralHome->service_hours;
            $funeralHome->user_id = auth()->id();
            $funeralHome->save();

            return redirect()
                ->route('funeral.details')
                ->with('success', 'Additional funeral home details updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function show()
    {
        $this->check_all_premiumsubscriptions();
        $funeralOwnersCount = User::where('role', 'Funeral')
            ->where('status', 'Active')
            ->get();
        $funeralOwners = User::where('role', 'Funeral')
            ->where('status', 'Active')
            ->count();
        $details = RCCDetail::first();

        $owner1 = $funeralOwnersCount->get(0);
        $owner2 = $funeralOwnersCount->get(1);

        $data1 = $owner1 ? FuneralHome::where('user_id', $owner1->id)->get() : collect();
        $data2 = $owner2 ? FuneralHome::where('user_id', $owner2->id)->get() : collect();
        $funeral1 = $owner1
            ? PremiumSubscription::with('user')
                ->where('user_id', $owner1->id)
                ->get()
            : collect();
        $funeral2 = $owner2
            ? PremiumSubscription::with('user')
                ->where('user_id', $owner2->id)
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
        return view('layouts.navigation.services.funeral-home', compact('funeralOwnersCount', 'data1', 'data2', 'funeralOwners', 'funeral1', 'funeral2', 'details', 'rents', 'unreadNotifications'));
    }
    public function showFirst()
    {
        $this->check_all_premiumsubscriptions();
        $funeralOwners = User::where('role', 'Funeral')
            ->where('status', 'Active')
            ->orderBy('created_at')
            ->take(2)
            ->get();
        if ($funeralOwners->count() > 0) {
            $owner1 = $funeralOwners[0];
            $data = $this->fetchOwnerData($owner1);

            return view('layouts.navigation.services.funeral-home-1', $data);
        }

        abort(404, 'No funeral owners available.');
    }
    public function showSecond()
    {
        $this->check_all_premiumsubscriptions();
        $funeralOwners = User::where('role', 'Funeral')
            ->where('status', 'Active')
            ->orderBy('created_at')
            ->take(2)
            ->get();

        if ($funeralOwners->count() == 2) {
            $owner2 = $funeralOwners[1];

            $data = $this->fetchOwnerData($owner2);

            return view('layouts.navigation.services.funeral-home-2', $data);
        }

        abort(404, 'No funeral owners available.');
    }
    private function fetchOwnerData(User $owner)
    {
        $caskets = CasketUrn::where('user_id', $owner->id)
            ->where('type', 'Casket')
            ->orderBy('created_at', 'desc')
            ->get();
        $urns = CasketUrn::where('user_id', $owner->id)
            ->where('type', 'Urn')
            ->orderBy('created_at', 'desc')
            ->get();
        $purchaseProducts = FuneralPurchase::where('user_id', $owner->id)
            ->where('type', 'product')
            ->orderBy('created_at', 'desc')
            ->get();
        $purchaseServices = FuneralPurchase::where('user_id', $owner->id)
            ->where('type', 'service')
            ->orderBy('created_at', 'desc')
            ->get();
        $rentProducts = FuneralRent::where('user_id', $owner->id)
            ->where('type', 'product')
            ->orderBy('created_at', 'desc')
            ->get();
        $rentServices = FuneralRent::where('user_id', $owner->id)
            ->where('type', 'service')
            ->orderBy('created_at', 'desc')
            ->get();
        $fdetails = FuneralHome::where('user_id', $owner->id)->first();
        $details = RCCDetail::first();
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
        return compact('owner', 'caskets', 'urns', 'purchaseProducts', 'purchaseServices', 'rentProducts', 'rentServices', 'fdetails', 'details', 'rents', 'unreadNotifications');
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
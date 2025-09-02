<?php

namespace App\Http\Controllers;

use DateTime;
use Carbon\Carbon;
use App\Models\Rent;
use App\Models\User;
use App\Models\Deceased;
use App\Models\RCCDetail;
use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Models\BasicSubscription;
use App\Models\PremiumSubscription;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $showType = $request->input('showType');
        $search = $request->input('search');
        $query = Announcement::query(); 

        if ($showType) {
            $query->where('type', 'like', '%' . $showType . '%');
        }
        if ($search) {
            $query->where('announce_title', 'like', '%' . $search . '%');
        }
        if ($request->ajax()) {
            $announcements = $query->get();
            return response()->json($announcements);
        }

        $announcements = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.side-bar.announcements', compact('announcements', 'showType', 'search'));
    }
    public function store(Request $request)
    {
        $rules = [
            'announce_title' => 'required|string|max:50',
            'content' => 'required|string',
            'type' => 'required|in:Important Announcement,Normal Announcement',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ];

        $attributes = [
            'announce_title' => 'announcement title',
            'content' => 'announcement content',
            'type' => 'announcement type',
            'image' => 'announcement image',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $validated = $request->only('announce_title', 'content', 'type');

            if ($request->hasFile('image')) {
                $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('images/announcements'), $imageName);
                $validated['image'] = $imageName;
            }

            // Create the announcement
            Announcement::create($validated);

            return redirect()
                ->route('admin.announcements.index')
                ->with('success', 'Announcement created successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function update(Request $request, Announcement $announcement)
    {
        $rules = [
            'announce_title' => 'required|string|max:50',
            'content' => 'required|string',
            'type' => 'required|in:Important Announcement,Normal Announcement',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ];

        $attributes = [
            'announce_title' => 'announcement title',
            'content' => 'announcement content',
            'type' => 'announcement type',
            'image' => 'announcement image',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $validated = $request->only('announce_title', 'content', 'type');

            if ($request->hasFile('image')) {
                // Delete the old image if it exists
                if ($announcement->image && file_exists(public_path('images/announcements/' . $announcement->image))) {
                    unlink(public_path('images/announcements/' . $announcement->image));
                }

                // Upload the new image
                $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('images/announcements'), $imageName);
                $validated['image'] = $imageName;
            }

            $announcement->update($validated);

            return redirect()
                ->route('admin.announcements.index')
                ->with('success', 'Announcement updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function destroy(Announcement $announcement)
    {
        try {
            if ($announcement->image && file_exists(public_path('images/announcements/' . $announcement->image))) {
                unlink(public_path('images/announcements/' . $announcement->image));
            }

            $announcement->delete();

            return redirect()
                ->route('admin.announcements.index')
                ->with('success', 'Announcement deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function showHome(Request $request)
    {
        $this->check_all_basicsubscriptions();
        $this->check_all_premiumsubscriptions();
        $this->notification();
        $selectedMonth = $request->input('showType') ?? now()->format('m');
        $query = Announcement::query();

        if ($selectedMonth) {
            $query->whereMonth('created_at', $selectedMonth);
        }
        $important = Announcement::where('type', 'Important Announcement')
            ->orderBy('created_at', 'desc')
            ->get();

        $announcements = $query->orderBy('created_at', 'desc')->paginate(6);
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
        return view('layouts.navigation.home', compact('details', 'announcements', 'important', 'rents', 'unreadNotifications'));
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
    public function notification()
    {
        $current_date = new DateTime();

        $rents = Rent::select('id', 'end_date', 'status', 'notif')->get();
        foreach ($rents as $rent) {
            if (!$rent->end_date) {
                continue;
            }

            $end_date = new DateTime($rent->end_date);
            $diff_days = $current_date->diff($end_date)->days;
            $status = $rent->status;
            $notif = $rent->notif;

            if ($diff_days > 365) {
                $notif = '0'; // More than 1 year left
            } elseif ($diff_days == 365) {
                $status = '3'; // 1 year left
                $notif = '2';
            } elseif ($diff_days == 30) {
                $status = '2'; // 1 month left
                $notif = '2';
            } elseif ($diff_days == 1) {
                $status = '1'; // 1 day left
                $notif = '2';
            } elseif ($diff_days == 0) {
                $status = '0'; // Due today
                $notif = '2';
            } else {
                // For other days (like 364 or less than a year), set notif to 1
                $notif = '1';
            }

            if ($status !== $rent->status || $notif !== $rent->notif) {
                $rent->status = $status;
                $rent->notif = $notif;
                $rent->save();
            }
        }
    }
}
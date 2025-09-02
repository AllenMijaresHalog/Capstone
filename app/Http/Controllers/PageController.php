<?php

namespace App\Http\Controllers;
use App\Models\Rent;
use App\Models\order;
use App\Models\Deceased;
use App\Models\CasketUrn;
use App\Models\RCCDetail;
use App\Models\FuneralRent;
use Illuminate\Http\Request;
use App\Models\TombCleanings;
use App\Models\FuneralPurchase;
use App\Models\BasicSubscription;
use App\Models\PremiumSubscription;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

class PageController extends Controller
{
    //Create Account Page
    public function partner()
    {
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
        return view('layouts.navigation.partner-with-us', compact('details', 'rents', 'unreadNotifications'));
    }
    public function HS()
    {
        $details = RCCDetail::first();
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
        return view('layouts.footer.help-support', compact('details', 'rents', 'unreadNotifications'));
    }
    public function TS()
    {
        $details = RCCDetail::first();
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
        return view('layouts.footer.term-service', compact('details', 'rents', 'unreadNotifications'));
    }
    public function PPolicy()
    {
        $details = RCCDetail::first();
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
        return view('layouts.footer.privacy-policy', compact('details', 'rents', 'unreadNotifications'));
    }
    public function showAdmin()
    {
        $userId = Auth::id();
        $basic = BasicSubscription::
        whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->count();

        $basicMonth = BasicSubscription::
        whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->count();

        $premiumMonth = PremiumSubscription::
        whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->count();

        $subscription = $basicMonth + $premiumMonth;

        $activeBasic = BasicSubscription::where('status', 'subscribed')->count();
        $activePremium = PremiumSubscription::where('status', 'subscribed')->count();
        $active = $activeBasic + $activePremium;

        $completeMonth = order::where('status', 'Completed')
        ->whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->whereNotNull('tomb_id') 
        ->count();

        $basicReport = BasicSubscription::
        whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->get();
        $PremiumReport = PremiumSubscription::with('user')
        ->whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->get();

        $basicSubscriptions = BasicSubscription::where('status', 'subscribed')
        ->whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->get();

        $premiumSubscriptions = PremiumSubscription::with('user')
        -> where('status', 'subscribed')
        ->whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->get();

        $activeReport = $basicSubscriptions->concat($premiumSubscriptions);

        $totalReport = $basicReport->concat($PremiumReport);

        $cleaningReport = order::with('user')
        ->where('status', 'Completed')
        ->whereMonth('updated_at', now()->month)
        ->whereYear('updated_at', now()->year)
        ->whereNotNull('tomb_id') 
        ->get();
        return view('admin.side-bar.dashboard', compact('basic', 'subscription', 'active', 'completeMonth', 'basicReport', 'activeReport', 'totalReport', 'cleaningReport'));
        
    }
    public function showFuneral()
    {
        $userId = Auth::id();
        $casketUrn = CasketUrn::where('user_id', $userId)->count();
        $Pproduct = FuneralPurchase::where('user_id', $userId)->where('type', 'product')->count();
        $Rproduct = FuneralRent::where('user_id', $userId)->where('type', 'product')->count();
        $Pservice = FuneralPurchase::where('user_id', $userId)->where('type', 'service')->count();
        $Rservice = FuneralRent::where('user_id', $userId)->where('type', 'service')->count();
        $products = $Pproduct + $Rproduct;
        $services = $Pservice + $Rservice;
        $total = $casketUrn + $products + $services;

        return view('funeral.side-bar.dashboard', compact('casketUrn', 'products', 'services', 'total'));
    }
    public function showFlower()
    {
        $userId = Auth::id();

        // Pending orders
        $pending = order::whereHas('flower', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'Pending')
            ->whereDate('updated_at', now()->toDateString())
            ->count();

        // Cancelled orders
        $cancelled = order::whereHas('flower', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'Cancelled')
            ->whereDate('updated_at', now()->toDateString())
            ->count();

        // Completed orders today
        $completeToday = order::whereHas('flower', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'Completed')
            ->whereDate('updated_at', now()->toDateString())
            ->count();

        // Completed orders this month
        $completeMonth = order::whereHas('flower', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'Completed')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();

        return view('flowers.side-bar.dashboard', compact('pending', 'cancelled', 'completeToday', 'completeMonth'));
    }
    public function showCaretaker()
    {
        $userId = Auth::id();

        // Pending orders
        $pending = order::whereHas('tomb', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'Pending')
            ->whereDate('updated_at', now()->toDateString())
            ->count();

        // Cancelled orders
        $cancelled = order::whereHas('tomb', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'Cancelled')
            ->whereDate('updated_at', now()->toDateString())
            ->count();

        // Completed orders today
        $completeToday = order::whereHas('tomb', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'Completed')
            ->whereDate('updated_at', now()->toDateString())
            ->count();

        // Completed orders this month
        $completeMonth = order::whereHas('tomb', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'Completed')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();

        return view('caretaker.side-bar.dashboard', compact('pending', 'cancelled', 'completeToday', 'completeMonth'));
    }
}
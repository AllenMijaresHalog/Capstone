<?php

namespace App\Http\Controllers\Auth;

use DateTime;
use App\Models\Rent;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\PremiumSubscription;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Auth\LoginRequest;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        $this->check_all_premiumsubscriptions();
        $this->notification();
        return view('visitors.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->status !== 'Active') {
                Auth::logout();
                return back()
                    ->withErrors([
                        'login' => 'Your account is already expired. Please renew your subscription to login again.',
                    ])
                    ->withInput(['email' => $request->email]);
            }

            if ($user->role === 'Customer' && !$user->deceased()->exists()) {
                Auth::logout();
                return back()
                    ->withErrors([
                        'login' => "You can't log in to your account. The deceased record connected to your account has been deleted or doesn't exist. Please contact or visit the Roman Catholic Cemetery for inquiry.",
                    ])
                    ->withInput(['email' => $request->email]);
            }

            $request->session()->regenerate();

            if ($user->role === 'Admin') {
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($user->role === 'Customer') {
                return redirect()->intended(route('home'));
            } elseif ($user->role === 'Caretaker') {
                return redirect()->intended(route('caretaker.dashboard'));
            } elseif ($user->role === 'Funeral') {
                return redirect()->intended(route('funeral.dashboard'));
            } elseif ($user->role === 'Flower') {
                return redirect()->intended(route('flowershop.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors([
                'login' => 'Sorry, the email or password you entered is incorrect. Please try again.',
            ])
            ->withInput(['email' => $request->email]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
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
                $notif = '0';
            } elseif ($diff_days == 365) {
                $status = '3';
                $notif = '2';
            } elseif ($diff_days == 30) {
                $status = '2';
                $notif = '2';
            } elseif ($diff_days == 1) {
                $status = '1';
                $notif = '2';
            } elseif ($diff_days == 0) {
                $status = '0';
                $notif = '2';
            } else {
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
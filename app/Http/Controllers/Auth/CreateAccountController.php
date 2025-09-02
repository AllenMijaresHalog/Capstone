<?php

namespace App\Http\Controllers\Auth;

use DateTime;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Deceased;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Models\PremiumSubscription;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Validator;

class CreateAccountController extends Controller
{
    public function create(): View
    {
        return view('visitors.create-account');
    }
    public function createAccount(Request $request)
    {
        $rules = [
            'first_dname' => 'required|string|max:50',
            'middle_dname' => 'required|string|max:50',
            'last_dname' => 'required|string|max:50',
            'birth_date' => 'required|date',
            'death_date' => 'required|date',
            'location' => 'required|string|max:100',
            'rel' => 'required|string',
            'role' => 'required',
            'username' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        $attributes = [
            'first_dname' => 'Deceased First Name',
            'middle_dname' => 'Deceased Middle Name',
            'last_dname' => 'Deceased Last Name',
            'birth_date' => 'Deceased Birth Date',
            'death_date' => 'Deceased Death Date',
            'location' => 'Deceased Tomb Location',
            'rel' => 'Relationship with Deceased',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Check if the deceased record already exists
            $deceased = Deceased::where('first_dname', $request->input('first_dname'))
                ->where('middle_dname', $request->input('middle_dname'))
                ->where('last_dname', $request->input('last_dname'))
                ->where('birth_date', $request->input('birth_date'))
                ->where('death_date', $request->input('death_date'))
                ->where('location', $request->input('location'))
                ->first();

            if ($deceased) {
                $userCount = $deceased->users()->count();

                // If 3 users are already associated with this deceased record, show an error
                if ($userCount >= 3) {
                    return redirect()
                        ->route('create')
                        ->with('error', 'Account creation failed. The deceased record you provided is already linked to the maximum allowed number of users (3). Please use a different deceased record.');
                }
            } else {
                // Create a new deceased record if none exists
                $deceased = Deceased::create([
                    'first_dname' => $request->input('first_dname'),
                    'middle_dname' => $request->input('middle_dname'),
                    'last_dname' => $request->input('last_dname'),
                    'birth_date' => $request->input('birth_date'),
                    'death_date' => $request->input('death_date'),
                    'location' => $request->input('location'),
                ]);
            }

            // Create the new user account
            $user = User::create([
                'role' => $request->input('role'),
                'username' => $request->input('username'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]);

            $user->deceased()->attach($deceased->id, ['relationship' => $request->input('rel')]);

            return redirect()
                ->route('create')
                ->with('success', 'Account created successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function subscriberAccount(Request $request)
    {
        $rules = [
            'status' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'duration' => 'required|numeric|max:20',
            'location' => 'required|string|max:100',
            'Infoemail' => 'required|email|max:50',
            'phone_number' => 'required|string|max:20',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'reciever_name' => 'required|string|max:50',
            'role' => 'required|in:Flower,Funeral',
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', Rules\Password::defaults()],
        ];

        $attributes = [
            'start_date' => 'subscription start date',
            'end_date' => 'subscription end date',
            'duration' => 'subscription duration',
            'location' => 'subscriber location',
            'Infoemail' => 'subscriber email',
            'phone_number' => 'subscriber phone number',
            'payment_date' => 'payment date',
            'reciever_name' => 'payment receiver',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $role = $request->input('role');

            $activeCount = PremiumSubscription::where('status', 'subscribed')
                ->whereHas('user', function ($query) use ($role) {
                    $query->where('role', $role);
                })
                ->count();

            if (($role === 'Flower' && $activeCount >= 1) || ($role === 'Funeral' && $activeCount >= 2)) {
                return redirect()
                    ->back()
                    ->with('limit', "Cannot create a new subscription. Active subscription limit reached for the $role role.");
            }

            $user = User::create([
                'role' => $role,
                'username' => $request->input('username'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]);

            PremiumSubscription::create([
                'status' => $request->input('status'),
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date'),
                'duration' => $request->input('duration'),
                'location' => $request->input('location'),
                'email' => $request->input('Infoemail'),
                'phone_number' => $request->input('phone_number'),
                'amount' => $request->input('amount'),
                'payment_date' => $request->input('payment_date'),
                'reciever_name' => $request->input('reciever_name'),
                'user_id' => $user->id,
            ]);

            return redirect()
                ->route('admin.premium.index')
                ->with('success', 'Premium Subscription added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function index()
    {
        $this->check_all_premiumsubscriptions();
        $premium = PremiumSubscription::with('user')->get();
        return view('admin.side-bar.premium-subscription', compact('premium'));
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
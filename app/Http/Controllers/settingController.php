<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PremiumSubscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class SettingController extends Controller
{
    public function Adminsview()
    {
        return view('admin.include.admins-setting');
    }

    public function Caretakersview()
    {
        return view('caretaker.include.caretaker-setting');
    }

    public function Funeralview()
    {   
        $user = Auth::user()->id;
        $subscription = PremiumSubscription::where('user_id', $user)->first();
        return view('funeral.include.subscribe-setting', compact('subscription'));
    }

    public function FlowerView()
    {   
        $user = Auth::user()->id;
        $subscription = PremiumSubscription::where('user_id', $user)->first();
        return view('flowers.include.subscribe-setting', compact('subscription'));
    }

    public function update(Request $request)
    {
        $rules = [
            'username' => 'nullable|string|max:255|unique:users,username,' . Auth::id(),
            'email' => 'nullable|email|max:255|unique:users,email,' . Auth::id(),
        ];

        $validator = Validator::make($request->all(), $rules, []);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user = Auth::user();
            $user->username = $request->input('username');
            $user->email = $request->input('email');
            $user->save();

            return redirect()
                ->back()
                ->with('success', 'Account details updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function changePassword(Request $request)
    {
        $rules = [
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::defaults()],
        ];

        $attributes = [
            'current_password' => 'current password',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['error' => 'Current password is incorrect']);
            }

            $user->password = Hash::make($request->password);
            $user->save();

            return back()->with('success', 'Password changed successfully!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
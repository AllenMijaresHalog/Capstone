<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\Rent;
use App\Models\User;
use App\Models\Deceased;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CustomerController extends Controller
{
    public function settings()
    {
        $this->notification();
        $userId = Auth::id();
        $deceasedRecords = User::find($userId)
            ->deceased()
            ->orderBy('deceased_family_user.created_at', 'asc')
            ->take(3)
            ->get();

        $user = auth()->user();
        $rents = Rent::with('deceased')
            ->where('user_id', $user->id)
            ->get();
        $deceaseds = $user->deceased ?? collect();
        $data1 = $deceasedRecords->get(0);
        $data2 = $deceasedRecords->get(1);
        $data3 = $deceasedRecords->get(2);

        return view('customer.header.settings', compact('data1', 'data2', 'data3', 'deceaseds', 'rents'));
    }

    public function update(Request $request)
    {
        $rules = [
            'username' => 'nullable|string|max:255|unique:users,username,' . Auth::id(),
            'email' => 'nullable|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:100',
        ];

        $validator = Validator::make($request->all(), $rules);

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

            $familyInfo = $user->familyInfo()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone_number' => $request->input('phone'),
                    'address' => $request->input('address'),
                ]
            );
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
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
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
    public function deleteAccount(Request $request)
    {
        try {
            $user = Auth::user();

            Auth::logout();

            $user->delete();
            return redirect('/')->with('success', 'Your account has been deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function updateLoc(Request $request)
    {
        try {
            $request->validate([
                'location' => 'required|string|max:100',
                'did' => 'required',
            ]);

            $deceased = Deceased::find($request->input('did'));

            if ($deceased) {
                $deceased->location = $request->input('location');
                $deceased->save();

                return back()->with('success', 'Location changed successfully!');
            } else {
                return back()->with('error', 'Deceased record not found.');
            }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function findDeceasedForAcc(Request $request)
    {
        $request->validate([
            'FindFDName' => 'required|string|max:50',
            'FindMDName' => 'required|string|max:50',
            'FindLDName' => 'required|string|max:50',
            'FindBDate' => 'required|date',
            'FindDDate' => 'required|date',
            'FindLocation' => 'required|string',
        ]);

        $findFDName = strtolower($request->input('FindFDName'));
        $findMDName = strtolower($request->input('FindMDName'));
        $findLDName = strtolower($request->input('FindLDName'));
        $findBDate = $request->input('FindBDate');
        $findDDate = $request->input('FindDDate');
        $findLocation = strtolower($request->input('FindLocation'));

        $deceasedRecords = Deceased::whereRaw('LOWER(first_dname) = ?', [$findFDName])
            ->whereRaw('LOWER(middle_dname) = ?', [$findMDName])
            ->whereRaw('LOWER(last_dname) = ?', [$findLDName])
            ->where('birth_date', $findBDate)
            ->where('death_date', $findDDate)
            ->whereRaw('LOWER(location) = ?', [$findLocation])
            ->get();

        $deceasedRecordsWithUserCount = $deceasedRecords->map(function ($deceased) {
            $deceased->userCount = $deceased->users()->count();
            return $deceased;
        });

        return response()->json(['deceased' => $deceasedRecordsWithUserCount]);
    }
    public function storeDeceased(Request $request)
    {
        $rules = [
            'fdname' => 'required|string|max:50',
            'mdname' => 'required|string|max:50',
            'ldname' => 'required|string|max:50',
            'bdate' => 'required|date',
            'ddate' => 'required|date|after_or_equal:bdate',
            'dlocation' => 'required|string|max:100',
            'drelationship' => 'required|string',
        ];

        $attributes = [
            'fdname' => 'deceased first name',
            'mdname' => 'deceased middle name',
            'ldname' => 'deceased last name',
            'bdate' => 'deceased birthdate',
            'ddate' => 'deceased deathdate',
            'dlocation' => 'tomb location',
            'drelationship' => 'relationship',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $deceased = Deceased::where('first_dname', $request->input('fdname'))
                ->where('middle_dname', $request->input('mdname'))
                ->where('last_dname', $request->input('ldname'))
                ->where('birth_date', $request->input('bdate'))
                ->where('death_date', $request->input('ddate'))
                ->where('location', $request->input('dlocation'))
                ->first();

            if ($deceased) {
                if (
                    $deceased
                        ->users()
                        ->where('user_id', Auth::id())
                        ->exists()
                ) {
                    return redirect()
                        ->route('customer.settings')
                        ->with('error', 'You are already associated with this deceased record.');
                }

                $userCount = $deceased->users()->count();
                if ($userCount >= 3) {
                    return redirect()
                        ->route('customer.settings')
                        ->with('error', 'This deceased record is already linked to the maximum allowed number of users (3). Please search again for a different deceased record.');
                }
            } else {
                $deceased = Deceased::create([
                    'first_dname' => $request->input('fdname'),
                    'middle_dname' => $request->input('mdname'),
                    'last_dname' => $request->input('ldname'),
                    'birth_date' => $request->input('bdate'),
                    'death_date' => $request->input('ddate'),
                    'location' => $request->input('dlocation'),
                ]);
            }

            $deceased->users()->syncWithoutDetaching([
                Auth::id() => ['relationship' => $request->input('drelationship'), 'created_at' => now()],
            ]);

            return redirect()
                ->route('customer.settings')
                ->with('success', 'Deceased record added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function destroy(Request $request)
    {
        try {
            $request->validate([
                'did' => 'required',
            ]);

            $deceased = Deceased::find($request->input('did'));
            $deceased->users()->detach(Auth::id());

            return redirect()
                ->route('customer.settings')
                ->with('success', 'Your connection to the deceased record has been removed.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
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
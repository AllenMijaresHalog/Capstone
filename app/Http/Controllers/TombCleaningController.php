<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\User;
use App\Models\order;
use App\Models\Deceased;
use App\Models\RCCDetail;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\TombCleanings;
use App\Models\PaymentDetails;
use Illuminate\Support\Facades\Auth;

class TombCleaningController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $basicCleaning = TombCleanings::where('user_id', $userId)->where('type', 'basic')->first();
        $advancedCleaning = TombCleanings::where('user_id', $userId)->where('type', 'advanced')->first();

        return view('caretaker.side-bar.tomb-cleaning', compact('basicCleaning', 'advancedCleaning'));
    }

    public function updateBasicDetails(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'price_description' => 'required|string',
        ]);

        try {
            $userId = Auth::id();
            $tombCleaning = TombCleanings::updateOrCreate(
                ['user_id' => $userId, 'type' => 'basic'],
                [
                    'description' => $request->description,
                    'price' => $request->price,
                    'price_description' => $request->price_description,
                ]
            );

            return redirect()->route('caretaker.tombcleaning.index')->with('success', 'Basic tomb cleaning details updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function updateAdvancedDetails(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'price_description' => 'required|string',
        ]);

        try {
            $userId = Auth::id();
            $tombCleaning = TombCleanings::updateOrCreate(
                ['user_id' => $userId, 'type' => 'advanced'],
                [
                    'description' => $request->description,
                    'price' => $request->price,
                    'price_description' => $request->price_description,
                ]
            );

            return redirect()->route('caretaker.tombcleaning.index')->with('success', 'Advanced tomb cleaning details updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    

    public function show()
    {
        $tombs = TombCleanings::all();
        $details = RCCDetail::first();
        $user = auth()->user();
        $deceaseds = $user->deceased ?? collect();
        $methods = PaymentMethod::whereHas('user', function ($query) {
            $query->where('role', 'Caretaker');
        })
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


        // Pass the data to the view
        return view('layouts.navigation.services.tomb-cleaning', compact('tombs', 'details', 'deceaseds', 'methods', 'rents', 'unreadNotifications'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'deceased' => 'required',
            'tombc' => 'required',
            'contact_num' => 'required',
            'total_fee' => 'required|numeric|min:0',
            'payment_method' => 'required',
            'number' => 'required|max:20',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sender_name' => 'nullable|string|max:50',
            'sender_num' => 'nullable|string|max:20',
            'amount' => 'required|numeric|min:0',
            'transaction_dt' => 'required',
            'transaction_rn' => 'required|max:100',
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
                'tomb_id' => $request->tombc,
                'payment_id' => $payment->id,
                'contact_num' => $request->contact_num,
                'total_fee' => $request->total_fee,
            ]);

            return redirect()
                ->route('tomb_cleaning')
                ->with('success', 'Your tomb cleaning service was placed successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
<?php

namespace App\Http\Controllers;
use App\Models\Rent;
use App\Models\RCCDetail;
use App\Models\Deceased;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RCCDetailsController extends Controller
{
    public function edit()
    {
        $details = RCCDetail::first();

        return view('admin.side-bar.rcc-details', compact('details'));
    }
    public function update(Request $request)
    {
        $rules = [
            'rcc_image' => 'nullable|image',
            'legend_image' => 'nullable|image',
            'tel_number' => 'required|string|max:20',
            'rcc_email' => 'required|email|max:50',
            'cemetery_hours' => 'required|string|max:30',
            'office_hours' => 'required|string|max:30',
            'office_break' => 'required|string|max:30',
        ];

        $attributes = [
            'tel_number' => 'telephone number',
            'rcc_email' => 'email',
            'cemetery_hours' => 'cemetery hours',
            'office_hours' => 'office hours',
            'office_break' => 'office break hours',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $details = RCCDetail::firstOrNew([]);

            if ($request->hasFile('rcc_image')) {
                $details->rcc_image = $request->file('rcc_image')->store('uploads', 'public');
            }
            if ($request->hasFile('legend_image')) {
                $details->legend_image = $request->file('legend_image')->store('uploads', 'public');
            }

            $details->tel_number = $request->input('tel_number');
            $details->cemetery_hours = $request->input('cemetery_hours');
            $details->office_hours = $request->input('office_hours');
            $details->office_break = $request->input('office_break');
            $details->rcc_email = $request->input('rcc_email');
            $details->save();

            return redirect()
                ->route('admin.rcc.details.edit')
                ->with('success', 'RCC details updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function show()
    {
        $details = RCCDetail::first();
        //For notification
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

        return view('layouts.header.RCC-Map', compact('details', 'rents', 'unreadNotifications'));
    }
    public function showAbout()
    {
        $details = RCCDetail::first();

        //For notification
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

        return view('layouts.navigation.cemetery-info.about-rcc', compact('details', 'rents', 'unreadNotifications'));
    }
}
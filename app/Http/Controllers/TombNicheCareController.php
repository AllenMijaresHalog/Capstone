<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\RCCDetail;
use Illuminate\Http\Request;
use App\Models\TombNicheCare;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TombNicheCareController extends Controller
{
    public function indextomb()
    {
        $tombCares = TombNicheCare::where('care_type', 'Tomb Care')->first();
        return view('admin.side-bar.tomb-care', compact('tombCares'));
    }
    public function indexniche()
    {
        $nicheCares = TombNicheCare::where('care_type', 'Niche Care')->first();
        return view('admin.side-bar.niche-care', compact('nicheCares'));
    }

    public function update(Request $request)
    {
        $rules = [
            'description' => 'required|string',
            'price_description' => 'required|string',
            'care_type' => 'required|in:Tomb Care,Niche Care',
        ];

        $attributes = [
            'price_description' => 'price description',
            'care_type' => 'care type',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $tombNicheCare = TombNicheCare::firstOrNew(['care_type' => $request->input('care_type')]);

            if ($request->input('care_type') === 'Tomb Care') {
                $tombNicheCare->description = $request->input('description');
                $tombNicheCare->price_description = $request->input('price_description');
                $tombNicheCare->save();

                return redirect()
                    ->route('admin.tomb.care.index')
                    ->with('success', 'Tomb Care service updated successfully.');
            }

            if ($request->input('care_type') === 'Niche Care') {
                $tombNicheCare->description = $request->input('description');
                $tombNicheCare->price_description = $request->input('price_description');
                $tombNicheCare->save();

                return redirect()
                    ->route('admin.niche.care.index')
                    ->with('success', 'Niche Care service updated successfully.');
            }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function showTombNicheCare()
    {
        $details = RCCDetail::first();
        $tombNicheCares = TombNicheCare::all();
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
        return view('layouts.navigation.cemetery-info.tomb-niche', compact('tombNicheCares', 'details', 'rents', 'unreadNotifications'));
    }
}
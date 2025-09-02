<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\RCCDetail;
use Illuminate\Http\Request;
use App\Models\AvailableTomb;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AvailableTombController extends Controller
{
    public function index()
    {
        return view('admin.side-bar.available-tomb', [
            'tombSpaces' => collect(),
            'selectedTombSpace' => null,
        ]);
    }
    public function show(Request $request)
    {
        $validated = $request->validate([
            'ShowTombSpace' => 'nullable|string',
        ]);

        $result = AvailableTomb::where('tomb_space', $validated['ShowTombSpace'])
            ->orderBy('row_number', 'asc')
            ->orderBy('col_number', 'asc')
            ->get();

        return view('admin.side-bar.available-tomb', [
            'tombSpaces' => $result,
            'selectedTombSpace' => $validated['ShowTombSpace'],
        ]);
    }

    public function showAvailableTomb()
    {
        $details = RCCDetail::first();
        $tombSpaces = AvailableTomb::orderBy('row_number', 'asc')
            ->orderBy('col_number', 'asc')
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

        return view('layouts.navigation.cemetery-info.available-tomb', compact('tombSpaces', 'details', 'rents', 'unreadNotifications'));
    }

    public function store(Request $request)
    {
        $rules = [
            'tomb_space' => 'required',
            'row_number' => 'required',
            'col_number' => 'required',
            'status' => 'required',
        ];

        $attributes = [
            'tomb_space' => 'tomb space',
            'row_number' => 'tomb row number',
            'col_number' => 'tomb column number',
            'status' => 'tomb space status',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $tomb = AvailableTomb::firstOrNew([
                'tomb_space' => $request->input('tomb_space'),
                'row_number' => $request->input('row_number'),
                'col_number' => $request->input('col_number'),
            ]);

            // If the tomb exists, update the status
            if ($tomb->exists) {
                $tomb->update([
                    'status' => $request->input('status'),
                ]);
                return redirect()
                    ->route('admin.available.tomb')
                    ->with('success', 'Tomb Space status updated successfully.');
            } else {
                // If the tomb doesn't exist, create a new record with all attributes
                $tomb->tomb_space = $request->input('tomb_space');
                $tomb->row_number = $request->input('row_number');
                $tomb->col_number = $request->input('col_number');
                $tomb->status = $request->input('status');
                $tomb->save();

                return redirect()
                    ->route('admin.available.tomb')
                    ->with('success', 'Tomb Space status updated successfully.');
            }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
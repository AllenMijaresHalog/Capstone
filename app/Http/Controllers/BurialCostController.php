<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\RCCDetail;
use App\Models\BurialCost;
use App\Models\BurialSpace;
use Illuminate\Http\Request;
use App\Models\BurialCostInfo;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BurialCostController extends Controller
{
    public function showBurialCost()
    {
        $costInfo = BurialCostInfo::first();
        $selectedBurialSpace = null;
        $burialSpaces = collect();

        if (!$costInfo) {
            $costInfo = BurialCostInfo::create([
                'cash_discount' => '5',
                'reserve_fee' => '5',
                'downpayment' => '30',
            ]);
        }
        return view('admin.side-bar.burial-cost', [
            'CostInfo' => $costInfo,
            'selectedBurialSpace' => $selectedBurialSpace,
            'BurialSpaces' => $burialSpaces,
        ]);
    }

    public function show(Request $request)
    {
        $validated = $request->validate([
            'ShowBurialSpace' => 'nullable|string',
        ]);

        $result = BurialCost::whereHas('burialSpace', function ($query) use ($validated) {
            if (!empty($validated['ShowBurialSpace'])) {
                $query->where('type', 'like', '%' . $validated['ShowBurialSpace'] . '%');
            }
        })
            ->with([
                'burialSpace' => function ($query) {
                    $query->orderBy('name', 'asc');
                },
            ])
            ->get();

        $CostInfo = BurialCostInfo::first();
        if (!$CostInfo) {
            $CostInfo = BurialCostInfo::create([
                'cash_discount' => '5',
                'reserve_fee' => '5',
                'downpayment' => '30',
            ]);
        }

        return view('admin.side-bar.burial-cost', [
            'BurialSpaces' => $result,
            'selectedBurialSpace' => $validated['ShowBurialSpace'],
            'CostInfo' => $CostInfo,
        ]);
    }
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'type' => 'required',
            'row_place' => 'required|max:50',
            'amount' => 'required|numeric|min:0',
        ];

        $attributes = [
            'row_place' => 'row place',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $burialSpace = BurialSpace::whereRaw('LOWER(name) = ?', [strtolower($request->input('name'))])
                ->where('type', $request->input('type'))
                ->first();

            if (!$burialSpace) {
                return redirect()
                    ->back()
                    ->with('notExist', 'Burial space does not exist. Please add a record on the burial space page first.');
            }

            // Create burial cost record
            BurialCost::create([
                'BurialSpace_id' => $burialSpace->id,
                'row_place' => $request->input('row_place'),
                'amount' => $request->input('amount'),
            ]);

            return redirect()
                ->route('admin.burial.cost')
                ->with('success', 'Burial space cost added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required',
            'type' => 'required',
            'row_place' => 'required|max:50',
            'amount' => 'required|numeric|min:0',
        ];

        $attributes = [
            'row_place' => 'row place',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $result = BurialCost::findOrFail($id);
            // Update the service
            $result->update([
                'row_place' => $request->input('row_place'),
                'Amount' => $request->input('amount'),
            ]);

            return redirect()
                ->route('admin.burial.cost')
                ->with('success', 'Burial space cost updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function updateCostInfo(Request $request)
    {
        $rules = [
            'cash_discount' => 'required',
            'reserve_fee' => 'required',
            'downpayment' => 'required',
        ];

        $attributes = [
            'cash_discount' => 'spot cash discount',
            'reserve_fee' => 'reservation fee',
            'downpayment' => 'downpayment fee',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $result = BurialCostInfo::first();

            if ($result) {
                // Update the existing record
                $result->update([
                    'cash_discount' => $request->input('cash_discount'),
                    'reserve_fee' => $request->input('reserve_fee'),
                    'downpayment' => $request->input('downpayment'),
                ]);

                return redirect()
                    ->route('admin.burial.cost')
                    ->with('success', 'Cost info updated successfully.');
            }

            return redirect()
                ->back()
                ->with('error', 'Cost info not found.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function destroy($id)
    {
        try {
            $result = BurialCost::findOrFail($id);

            $result->delete();

            return redirect()
                ->route('admin.burial.cost')
                ->with('success', 'Burial space cost deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function BurialCost(Request $request)
    {
        $validated = $request->validate([
            'ShowBurialSpace' => 'nullable|string',
            'name' => 'nullable|string',
            'row_place' => 'nullable|string',
        ]);

        $Spacename = BurialCost::whereHas('burialSpace', function ($query) use ($validated) {
            if (!empty($validated['ShowBurialSpace'])) {
                $query->where('type', 'like', '%' . $validated['ShowBurialSpace'] . '%');
            }
        })
            ->with([
                'burialSpace' => function ($query) {
                    $query->orderBy('name', 'asc');
                },
            ])
            ->get();
        $SpaceRow = BurialCost::whereHas('burialSpace', function ($query) use ($validated) {
            if (!empty($validated['ShowBurialSpace'])) {
                $query->where('type', 'like', '%' . $validated['ShowBurialSpace'] . '%');
            }
            if (!empty($validated['name'])) {
                $query->where('name', 'like', '%' . $validated['name'] . '%');
            }
        })
            ->orderBy('row_place', 'desc')
            ->get();
        $amount = BurialCost::whereHas('burialSpace', function ($query) use ($validated) {
            if (!empty($validated['ShowBurialSpace'])) {
                $query
                    ->where('type', 'like', '%' . $validated['ShowBurialSpace'] . '%')
                    ->where('name', $validated['name'])
                    ->where('row_place', $validated['row_place']);
            }
        })->first();

        $details = RCCDetail::first();
        $CostInfo = BurialCostInfo::first();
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

        return view('layouts.navigation.burial-cost', [
            'BurialSpaces' => $Spacename,
            'BurialRows' => $SpaceRow,
            'selectedBurialSpace' => $validated['ShowBurialSpace'],
            'selectedName' => $validated['name'],
            'row_place' => $validated['row_place'],
            'CostInfo' => $CostInfo,
            'selectedName' => $request->input('name'),
            'BurialAmount' => $amount,
            'details' => $details,
            'rents' => $rents,
            'unreadNotifications' => $unreadNotifications,
        ]);
    }
    public function showCost()
    {
        $details = RCCDetail::first();
        $CostInfo = BurialCostInfo::first();
        $selectedBurialSpace = null;
        $BurialSpaces = collect();
        $BurialRows = collect();
        $amount = null;
        $row_place = null;
        $selectedName = null;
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

        return view('layouts.navigation.burial-cost', [
            'CostInfo' => $CostInfo,
            'selectedBurialSpace' => $selectedBurialSpace,
            'BurialSpaces' => $BurialSpaces,
            'BurialRows' => $BurialRows,
            'BurialAmount' => $amount,
            'details' => $details,
            'row_place' => $row_place,
            'selectedName' => $selectedName,
            'rents' => $rents,
            'unreadNotifications' => $unreadNotifications,
        ]);
    }
}
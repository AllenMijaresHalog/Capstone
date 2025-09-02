<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NotifController extends Controller
{
    public function store(Request $request)
    {
        $rules = [
            'deceased' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'duration' => 'required|numeric',
        ];

        $attributes = [
            'start_date' => 'rent start date',
            'end_date' => 'rent end date',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            Rent::create([
                'deceased_id' => $request->deceased,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'duration' => $request->duration,
                'user_id' => Auth::id(),
            ]);

            return redirect()
                ->route('customer.settings')
                ->with('success', 'Rent Info added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function update(Request $request, $id)
    {
        $rules = [
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'duration' => 'required|numeric',
        ];

        $attributes = [
            'start_date' => 'rent start date',
            'end_date' => 'rent end date',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $basic = Rent::findOrFail($id);

            // Update the service
            $basic->update([
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'duration' => $request->duration,
            ]);

            return redirect()
                ->route('customer.settings')
                ->with('success', 'Rent Info updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function destroy($id)
    {
        try {
            $result = Rent::findOrFail($id);

            $result->delete();

            return redirect()
                ->route('customer.settings')
                ->with('success', 'Record deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
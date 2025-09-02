<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\RCCDetail;
use Illuminate\Http\Request;
use App\Models\RemainsRemoved;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RemainsRemovedController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->input('month');
        $search = $request->input('search');
        $query = RemainsRemoved::query();

        if ($selectedMonth) {
            $query->whereMonth('date_removed', $selectedMonth);
        }
        if ($search) {
            $query->whereRaw("CONCAT(first_dname, ' ', IFNULL(middle_dname, ''), ' ', last_dname) LIKE ?", ['%' . $search . '%']);   
        }

        if ($request->ajax()) {
            $remainsRemoved = $query->orderBy('date_removed', 'desc')->get();
            return response()->json($remainsRemoved);
        }

        $remainsRemoved = $query->orderBy('first_dname')->paginate(10);

        return view('caretaker.side-bar.remains-removed', compact('remainsRemoved', 'selectedMonth', 'search'));
    }
    public function store(Request $request)
    {
        $rules = [
            'first_dname' => 'required|string|max:50',
            'middle_dname' => 'required|string|max:50',
            'last_dname' => 'required|string|max:50',
            'birth_date' => 'required|date',
            'deceased_date' => 'required|date|after_or_equal:birth_date',
            'date_removed' => 'required|date|after_or_equal:deceased_date',
        ];

        $attributes = [
            'first_dname' => 'deceased first name',
            'middle_dname' => 'deceased middle name',
            'last_dname' => 'deceased last name',
            'birth_date' => 'deceased birth date',
            'deceased_date' => 'deceased death date',
            'date_removed' => 'date removed',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            RemainsRemoved::create($request->all());

            return redirect()
                ->route('caretaker.remains-removed.index')
                ->with('success', 'Remains removed record added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'first_dname' => 'required|string|max:50',
            'middle_dname' => 'required|string|max:50',
            'last_dname' => 'required|string|max:50',
            'birth_date' => 'required|date',
            'deceased_date' => 'required|date|after_or_equal:birth_date',
                    'date_removed' => 'required|date|after_or_equal:deceased_date',
        ];

        $attributes = [
            'first_dname' => 'deceased first name',
            'middle_dname' => 'deceased middle name',
            'last_dname' => 'deceased last name',
            'birth_date' => 'deceased birth date',
            'deceased_date' => 'deceased death date',
            'date_removed' => 'date removed',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $remainsRemoved = RemainsRemoved::findOrFail($id);
            $remainsRemoved->update($request->all());

            return redirect()
                ->route('caretaker.remains-removed.index')
                ->with('success', 'Remains removed record updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function destroy($id)
    {
        try {
            $remainsRemoved = RemainsRemoved::findOrFail($id);
            $remainsRemoved->delete();

            return redirect()
                ->route('caretaker.remains-removed.index')
                ->with('success', 'Remains removed record deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function publicIndex(Request $request)
    {
        $selectedMonth = $request->input('month');
        $search = $request->input('search');
        $query = RemainsRemoved::query();
        if ($selectedMonth) {
            $query->whereMonth('date_removed', $selectedMonth);
        }
        if ($search) {
            $query->whereRaw("CONCAT(first_dname, ' ', IFNULL(middle_dname, ''), ' ', last_dname) LIKE ?", ['%' . $search . '%']);
        }
        if ($request->ajax()) {
            $remainsRemoved = $query->orderBy('date_removed', 'desc')->get();
            return response()->json($remainsRemoved);
        }
        $remainsRemoved = $query->orderBy('first_dname')->paginate(10);
        $details = RCCDetail::first();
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
        return view('customer.remains-removal', compact('remainsRemoved', 'selectedMonth', 'search', 'details', 'rents', 'unreadNotifications'));
    }
}
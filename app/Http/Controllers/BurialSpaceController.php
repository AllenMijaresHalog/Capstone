<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\RCCDetail;
use App\Models\BurialSpace;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BurialSpaceController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $query = BurialSpace::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($request->ajax()) {
            $burialSpaces = $query->get();
            return response()->json($burialSpaces);
        }

        $burialSpaces = $query->orderBy('name', 'asc')->paginate($perPage);

        return view('admin.side-bar.burial-spaces', compact('burialSpaces'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:50',
            'type' => 'required|string',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ];

        $attributes = [
            'name' => 'burial space name',
            'type' => 'burial space type',
            'description' => 'burial space description',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $imageName = null;
            if ($request->hasFile('image')) {
                $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('images/burial-spaces'), $imageName);
            }

            BurialSpace::create([
                'name' => $request->input('name'),
                'type' => $request->input('type'),
                'description' => $request->input('description'),
                'image' => $imageName,
            ]);

            return redirect()
                ->route('admin.burial-spaces.index')
                ->with('success', 'Burial space added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function edit($id)
    {
        $burialSpace = BurialSpace::findOrFail($id);
        return view('admin.burial-spaces.edit', compact('burialSpace'));
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required|string|max:50',
            'type' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ];

        $attributes = [
            'name' => 'burial space name',
            'type' => 'burial space type',
            'description' => 'burial space description',
        ];
        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $burialSpace = BurialSpace::findOrFail($id);

            $imageName = $burialSpace->image;
            if ($request->hasFile('image')) {
                if ($imageName && file_exists(public_path('images/burial-spaces/' . $imageName))) {
                    unlink(public_path('images/burial-spaces/' . $imageName));
                }
                $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('images/burial-spaces'), $imageName);
            }

            $burialSpace->update([
                'name' => $request->input('name'),
                'type' => $request->input('type'),
                'description' => $request->input('description'),
                'image' => $imageName,
            ]);

            return redirect()
                ->route('admin.burial-spaces.index')
                ->with('success', 'Burial space updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function destroy($id)
    {
        try {
            $burialSpace = BurialSpace::findOrFail($id); 

            if ($burialSpace->image && file_exists(public_path('images/burial-spaces/' . $burialSpace->image))) {
                unlink(public_path('images/burial-spaces/' . $burialSpace->image));
            }

            $burialSpace->delete();

            return redirect()
                ->route('admin.burial-spaces.index')
                ->with('success', 'Burial space deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function showBurialSpaces()
    {
        $details = RCCDetail::first();
        $burialSpaces = BurialSpace::all();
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
        return view('layouts.navigation.cemetery-info.burial-space', compact('burialSpaces', 'details', 'rents', 'unreadNotifications'));
    }
}
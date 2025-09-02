<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Flower;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FlowersController extends Controller
{
    public function index(Request $request)
    {
        $showType = $request->input('showType');
        $search = $request->input('search');

        $query = Flower::where('user_id', Auth::id());

        if ($showType) {
            $query->where('status', $showType);
        }

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        if ($request->ajax()) {
            $flowers = $query->get();
            return response()->json($flowers);
        }
        $flowers = $query->orderBy('name', 'asc')->paginate(10);

        return view('flowers.side-bar.flowers', compact('flowers', 'showType', 'search'));
    }
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:50',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ];

        $attributes = [
            'name' => 'flower name',
            'description' => 'flower description',
            'price' => 'flower price',
            'image' => 'flower image',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            if ($request->hasFile('image')) {
                // Generate unique filename with 'flowers' prefix
                $filename = 'flowers_' . Carbon::now()->format('YmdHis') . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();

                // Store image in public/storage/flowers
                $path = $request->file('image')->storeAs('flowers', $filename, 'public');
            }

            // Create the Flower record with 'status' set to 'Available' automatically
            Flower::create([
                'name' => $request->input('name'),
                'status' => 'Available',
                'image' => $path ?? null,
                'description' => $request->input('description'),
                'price' => $request->input('price'),
                'user_id' => Auth::id(),
            ]);

            return redirect()
                ->route('flowershop.flowers.index')
                ->with('success', 'Flower added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required|string|max:50',
            'status' => 'required|in:Available,Not Available',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ];

        $attributes = [
            'name' => 'flower name',
            'description' => 'flower description',
            'price' => 'flower price',
            'image' => 'flower image',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $flower = Flower::findOrFail($id);
            if ($request->hasFile('image')) {
                if ($flower->image && Storage::disk('public')->exists($flower->image)) {
                    Storage::disk('public')->delete($flower->image);
                }
                $filename = 'flowers_' . Carbon::now()->format('YmdHis') . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->storeAs('flowers', $filename, 'public');

                $flower->image = $path;
            }

            $flower->name = $request->input('name');
            $flower->status = $request->input('status');
            $flower->description = $request->input('description');
            $flower->price = $request->input('price');

            $flower->save();

            return redirect()
                ->route('flowershop.flowers.index')
                ->with('success', 'Flower updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function destroy($id)
    {
        try {
            $flower = Flower::findOrFail($id);

            // Delete image if exists
            if ($flower->image && Storage::disk('public')->exists($flower->image)) {
                Storage::disk('public')->delete($flower->image);
            }

            // Delete the record
            $flower->delete();

            return redirect()
                ->route('flowershop.flowers.index')
                ->with('success', 'Flower deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
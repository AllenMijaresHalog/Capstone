<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\FuneralRent;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FuneralRentController extends Controller
{
    public function index(Request $request)
    {
        $showType = $request->input('showType');
        $search = $request->input('search');
        $query = FuneralRent::where('user_id', Auth::id());
        if ($showType) {
            $query->where('type', 'like', '%' . $showType . '%');
        }

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($request->ajax()) {
            $funeralRents = $query->get();
            return response()->json($funeralRents);
        }

        $funeralRents = $query->orderBy('name', 'asc')->paginate(10);
        return view('funeral.side-bar.funeral-rent', compact('funeralRents', 'showType', 'search'));
    }
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:50',
            'type' => 'required|in:product,service',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'required|string',
            'price_description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ];

        $attributes = [
            'name' => 'casket/urn name',
            'price_description' => 'price description',
            'price' => 'casket/urn price',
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
                $filename = 'funeral-rent_' . Carbon::now()->format('YmdHis') . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->storeAs('funeral-rent', $filename, 'public');
            }

            FuneralRent::create([
                'name' => $request->input('name'),
                'type' => $request->input('type'),
                'image' => $path ?? null,
                'description' => $request->input('description'),
                'price_description' => $request->input('price_description'),
                'price' => $request->input('price'),
                'user_id' => Auth::id(),
            ]);

            return redirect()
                ->route('funeral.rent.index')
                ->with('success', 'Rent Service/Product added successfully.');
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
            'type' => 'required|in:product,service',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'required|string',
            'price_description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ];

        $attributes = [
            'name' => 'casket/urn name',
            'price_description' => 'price description',
            'price' => 'casket/urn price',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $funeralRent = FuneralRent::findOrFail($id);
            if ($request->hasFile('image')) {
                if ($funeralRent->image && Storage::disk('public')->exists($funeralRent->image)) {
                    Storage::disk('public')->delete($funeralRent->image);
                }

                $filename = 'funeral-rent_' . Carbon::now()->format('YmdHis') . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();

                $path = $request->file('image')->storeAs('funeral-rent', $filename, 'public');

                $funeralRent->image = $path;
            }
            $funeralRent->name = $request->input('name');
            $funeralRent->type = $request->input('type');
            $funeralRent->description = $request->input('description');
            $funeralRent->price_description = $request->input('price_description');
            $funeralRent->price = $request->input('price');

            $funeralRent->save();

            return redirect()
                ->route('funeral.rent.index')
                ->with('success', 'Rent Service/Product updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function destroy($id)
    {
        try {
            $funeralRent = FuneralRent::findOrFail($id);

            if ($funeralRent->image && Storage::disk('public')->exists($funeralRent->image)) {
                Storage::disk('public')->delete($funeralRent->image);
            }

            $funeralRent->delete();

            return redirect()
                ->route('funeral.rent.index')
                ->with('success', 'Rent Service/Product deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
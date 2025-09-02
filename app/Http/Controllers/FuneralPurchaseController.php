<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\FuneralPurchase;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FuneralPurchaseController extends Controller
{
    public function index(Request $request)
    {
        $showType = $request->input('showType');
        $search = $request->input('search');
        $query = FuneralPurchase::where('user_id', Auth::id());
        if ($showType) {
            $query->where('type', 'like', '%' . $showType . '%');
        }
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        if ($request->ajax()) {
            $funeralPurchases = $query->get();
            return response()->json($funeralPurchases);
        }
        $funeralPurchases = $query->orderBy('name', 'asc')->paginate(10);
        return view('funeral.side-bar.funeral-purchase', compact('funeralPurchases', 'showType', 'search'));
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
                $filename = 'funeral-purchase_' . Carbon::now()->format('YmdHis') . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->storeAs('funeral-purchase', $filename, 'public');
            }

            FuneralPurchase::create([
                'name' => $request->input('name'),
                'type' => $request->input('type'),
                'image' => $path ?? null,
                'description' => $request->input('description'),
                'price_description' => $request->input('price_description'),
                'price' => $request->input('price'),
                'user_id' => Auth::id(),
            ]);

            return redirect()
                ->route('funeral.purchase.index')
                ->with('success', 'Product/Service added successfully.');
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
            $funeralPurchase = FuneralPurchase::findOrFail($id);

            if ($request->hasFile('image')) {
                if ($funeralPurchase->image && Storage::disk('public')->exists($funeralPurchase->image)) {
                    Storage::disk('public')->delete($funeralPurchase->image);
                }
                $filename = 'funeral-purchase_' . Carbon::now()->format('YmdHis') . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();

                $path = $request->file('image')->storeAs('funeral-purchase', $filename, 'public');

                $funeralPurchase->image = $path;
            }
            $funeralPurchase->name = $request->input('name');
            $funeralPurchase->type = $request->input('type');
            $funeralPurchase->description = $request->input('description');
            $funeralPurchase->price_description = $request->input('price_description');
            $funeralPurchase->price = $request->input('price');

            $funeralPurchase->save();

            return redirect()
                ->route('funeral.purchase.index')
                ->with('success', 'Product/Service updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function destroy($id)
    {
        try {
            $funeralPurchase = FuneralPurchase::findOrFail($id);

            if ($funeralPurchase->image && Storage::disk('public')->exists($funeralPurchase->image)) {
                Storage::disk('public')->delete($funeralPurchase->image);
            }

            $funeralPurchase->delete();

            return redirect()
                ->route('funeral.purchase.index')
                ->with('success', 'Product/Service deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\CasketUrn;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CasketsUrnsController extends Controller
{
    public function index(Request $request)
    {
        $showType = $request->input('showType');
        $search = $request->input('search');
        $query = CasketUrn::where('user_id', Auth::id());

        if ($showType) {
            $query->where('type', 'like', '%' . $showType . '%');
        }

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($request->ajax()) {
            $casketsUrns = $query->get();
            return response()->json($casketsUrns);
        }

        $casketsUrns = $query->orderBy('name', 'asc')->paginate(10);

        return view('funeral.side-bar.casket-urn', compact('casketsUrns', 'showType', 'search'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:50',
            'type' => 'required|in:Casket,Urn',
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
                $filename = 'caskets-urns_' . Carbon::now()->format('YmdHis') . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->storeAs('caskets-urns', $filename, 'public');
            }

            CasketUrn::create([
                'name' => $request->input('name'),
                'type' => $request->input('type'),
                'image' => $path ?? null,
                'description' => $request->input('description'),
                'price_description' => $request->input('price_description'),
                'price' => $request->input('price'),
                'user_id' => Auth::id(),
            ]);

            return redirect()
                ->route('funeral.caskets.urns.index')
                ->with('success', 'Casket/Urn added successfully.');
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
            'type' => 'required|in:Casket,Urn',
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
            $casketUrn = CasketUrn::findOrFail($id);
            if ($request->hasFile('image')) {
                if ($casketUrn->image && Storage::disk('public')->exists($casketUrn->image)) {
                    Storage::disk('public')->delete($casketUrn->image);
                }
                $filename = 'caskets-urns_' . Carbon::now()->format('YmdHis') . '_' . Str::random(10) . '.' . $request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->storeAs('caskets-urns', $filename, 'public');
                $casketUrn->image = $path;
            }

            $casketUrn->name = $request->input('name');
            $casketUrn->type = $request->input('type');
            $casketUrn->description = $request->input('description');
            $casketUrn->price_description = $request->input('price_description');
            $casketUrn->price = $request->input('price');
            $casketUrn->save();

            return redirect()
                ->route('funeral.caskets.urns.index')
                ->with('success', 'Casket/Urn updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function destroy($id)
    {
        try {
            $casketUrn = CasketUrn::findOrFail($id);

            if ($casketUrn->image && Storage::disk('public')->exists($casketUrn->image)) {
                Storage::disk('public')->delete($casketUrn->image);
            }

            $casketUrn->delete();

            return redirect()
                ->route('funeral.caskets.urns.index')
                ->with('success', 'Casket/Urn deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
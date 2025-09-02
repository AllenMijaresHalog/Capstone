<?php

namespace App\Http\Controllers;

use App\Models\Deceased;
use App\Models\RCCDetail;
use App\Models\User;
use App\Models\FamilyInfo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DeceasedController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');

        // Eager load 'users.familyInfo' relationship
        $query = Deceased::with(['users.familyInfo']);

        if ($search) {
            $query->whereRaw("CONCAT(first_dname, ' ', IFNULL(middle_dname, ''), ' ', last_dname) LIKE ?", ['%' . $search . '%']);        
        }

        if ($request->ajax()) {
            $deceaseds = $query->get();

            $transformed = $deceaseds->map(function ($deceased) {
                return [
                    'id' => $deceased->id,
                    'first_dname' => $deceased->first_dname,
                    'middle_dname' => $deceased->middle_dname,
                    'last_dname' => $deceased->last_dname,
                    'birth_date' => $deceased->birth_date,
                    'death_date' => $deceased->death_date,
                    'location' => $deceased->location,
                    'family_info' => $deceased->users->map(function ($user) {
                        return [
                            'user_id' => $user->id,
                            'relationship' => $user->pivot->relationship,
                            'name' => $user->familyInfo->name ?? null,
                            'relation' => $user->familyInfo->relation ?? null,
                        ];
                    }),
                ];
            });

            return response()->json($transformed);
        }

        $deceaseds = $query->orderBy('first_dname', 'asc')->paginate($perPage);

        return view('caretaker.side-bar.deceased-record', compact('deceaseds'));
    }
    public function store(Request $request)
    {
        $rules = [
            'first_dname' => 'required|string|max:50',
            'middle_dname' => 'required|string|max:50',
            'last_dname' => 'required|string|max:50',
            'birth_date' => 'required|date',
            'death_date' => 'required|date|after_or_equal:birth_date',
            'location' => 'required|string|max:100',
        ];

        $attributes = [
            'first_dname' => 'deceased first name',
            'middle_dname' => 'deceased middle name',
            'last_dname' => 'deceased last name',
            'birth_date' => 'deceased birth date',
            'death_date' => 'deceased death date',
            'location' => 'tomb location',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $duplicate = Deceased::where('first_dname', $request->input('first_dname'))
                ->where('middle_dname', $request->input('middle_dname'))
                ->where('last_dname', $request->input('last_dname'))
                ->where('birth_date', $request->input('birth_date'))
                ->where('death_date', $request->input('death_date'))
                ->where('location', $request->input('location'))
                ->exists();

            if ($duplicate) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('duplicate_record', 'Record Already Exists');
            }

            Deceased::create([
                'first_dname' => $request->input('first_dname'),
                'middle_dname' => $request->input('middle_dname'),
                'last_dname' => $request->input('last_dname'),
                'birth_date' => $request->input('birth_date'),
                'death_date' => $request->input('death_date'),
                'location' => $request->input('location'),
            ]);

            return redirect()
                ->route('caretaker.deceased.index')
                ->with('success', 'Deceased record added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'location' => 'required|string|max:255',
        ];

        $attributes = [
            'location' => 'tomb location',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $deceased = Deceased::findOrFail($id);
            $deceased->update([
                'location' => $request->input('location'),
            ]);

            return redirect()
                ->route('caretaker.deceased.index')
                ->with('success', 'Deceased record updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function destroy($id)
    {
        try {
            $deceased = Deceased::findOrFail($id);

            $deceased->delete();

            return redirect()
                ->route('caretaker.deceased.index')
                ->with('success', 'Deceased record deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function findDeceasedForAcc(Request $request)
    {
        $request->validate([
            'FindFDName' => 'required|string|max:50',
            'FindMDName' => 'required|string|max:50',
            'FindLDName' => 'required|string|max:50',
            'FindBDate' => 'required|date',
            'FindDDate' => 'required|date',
            'FindLocation' => 'required|string',
        ]);

        $findFDName = strtolower($request->input('FindFDName'));
        $findMDName = strtolower($request->input('FindMDName'));
        $findLDName = strtolower($request->input('FindLDName'));
        $findBDate = $request->input('FindBDate');
        $findDDate = $request->input('FindDDate');
        $findLocation = strtolower($request->input('FindLocation'));
        $deceasedRecords = Deceased::whereRaw('LOWER(first_dname) = ?', [$findFDName])
            ->where('middle_dname', $findMDName)
            ->where('last_dname', $findLDName)
            ->where('birth_date', $findBDate)
            ->where('death_date', $findDDate)
            ->whereRaw('LOWER(location) = ?', [$findLocation])
            ->get();

        $deceasedRecordsWithUserCount = $deceasedRecords->map(function ($deceased) {
            $deceased->userCount = $deceased->users()->count();
            return $deceased;
        });

        return response()->json(['deceased' => $deceasedRecordsWithUserCount]);
    }
}
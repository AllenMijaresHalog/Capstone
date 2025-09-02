<?php

namespace App\Http\Controllers;
use App\Models\RCCDetail;
use App\Models\Announcement;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function show()
    {
        // Fetch the first RCCInfo entry from the database
        $details = RCCDetail::firstOrNew([]);
        $announcements = Announcement::all();

        // Pass the $details data to the view
        return view('layouts.home', compact('details', 'announcements'));
    }
}

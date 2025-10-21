<?php

namespace App\Http\Controllers;

use App\Models\HouseholdVisit;
use Illuminate\Http\Request;

class HouseholdVisitController extends Controller
{
    public function index()
    {
        $visits = HouseholdVisit::latest()->paginate(10);
        return view('visits.index', compact('visits'));
    }

    public function store(Request $request)
    {
        // validate + create
        // HouseholdVisit::create([...]);
        // return redirect()->back();
    }
}

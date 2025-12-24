<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Report;

class ReportController extends Controller
{
    // Show all reports (for homepage map)
    public function index()
    {
        $reports = Report::all();
        return view('welcome', compact('reports'));
    }

    // Show form to create a report
    public function create()
    {
        return view('reports.create');
    }

    // Store new report
    public function store(Request $request)
{
    // Validate input
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'type' => 'required|string',
        'photo' => 'nullable|image|max:2048', // max 2MB
    ]);

    // Handle photo upload
    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('reports', 'public');
        $validated['photo'] = $path;
    }

    // Set default latitude & longitude for now (later we can use map input)
    $validated['latitude'] = $request->input('latitude', 0);
    $validated['longitude'] = $request->input('longitude', 0);

    // Save to database and log result for debugging
    $report = Report::create($validated);
    Log::info('Report store attempt', ['validated' => $validated, 'created_id' => $report->id ?? null]);

    // Redirect with success message
    return redirect()->route('reports.create')->with('success', 'Report submitted successfully!');
}

}
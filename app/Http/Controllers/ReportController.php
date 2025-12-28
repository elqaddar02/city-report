<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class ReportController extends Controller
{
    // Show all reports (for homepage map)
    public function index()
    {
        $reports = Report::latest()->get();
        return view('reports.index', compact('reports'));
    }

    // Show form to create a report
    public function create()
    {
        return view('reports.create');
    }

    // Store new report
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('reports', 'public');
        }

        Report::create($data);

        return redirect()->route('reports.index')->with('success', 'Report created successfully.');
    }

    // Show a single report
    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }

    // Show form to edit a report
    public function edit(Report $report)
    {
        return view('reports.edit', compact('report'));
    }

    // Update an existing report
    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('reports', 'public');
        }

        $report->update($data);

        return redirect()->route('reports.index')->with('success', 'Report updated successfully.');
    }

    // Delete a report
    public function destroy(Report $report)
    {
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Report deleted successfully.');
    }
}
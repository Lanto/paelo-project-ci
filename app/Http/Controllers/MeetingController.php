<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $locale)
    {
        $meetings = Meeting::orderBy('meeting_name')->paginate(10);

        return view('meetings.index', compact('meetings', 'locale'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $locale)
    {
        return view('meetings.create', compact('locale'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $locale, Request $request)
    {
        $validated = $request->validate([
            'meeting_name' => ['required', 'string', 'max:255'],
        ]);

        Meeting::create($validated);

        return redirect()
            ->route('meetings.index', $locale)
            ->with('success', __('meetings.created'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $locale, Meeting $meeting)
    {
        return view('meetings.edit', compact('meeting', 'locale'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(string $locale, Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'meeting_name' => ['required', 'string', 'max:255'],
        ]);

        $meeting->update($validated);

        return redirect()
            ->route('meetings.index', $locale)
            ->with('success', __('meetings.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $locale, Meeting $meeting)
    {
        $meeting->delete();

        return redirect()
            ->route('meetings.index', $locale)
            ->with('success', __('meetings.deleted'));
    }
}


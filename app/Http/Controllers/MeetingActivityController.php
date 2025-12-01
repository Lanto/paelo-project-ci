<?php

namespace App\Http\Controllers;

use App\Models\MeetingActivity;
use Illuminate\Http\Request;

class MeetingActivityController extends Controller
{
    public function index(string $locale)
    {
        $activities = MeetingActivity::orderBy('meeting_activity_name')->paginate(10);

        return view('meeting_activities.index', compact('activities', 'locale'));
    }

    public function create(string $locale)
    {
        return view('meeting_activities.create', compact('locale'));
    }

    public function store(string $locale, Request $request)
    {
        $validated = $request->validate([
            'meeting_activity_name' => ['required', 'string', 'max:255'],
        ]);

        MeetingActivity::create($validated);

        return redirect()
            ->route('meeting-activities.index', $locale)
            ->with('success', __('meeting_activities.created'));
    }

    public function edit(string $locale, MeetingActivity $meeting_activity)
    {
        return view('meeting_activities.edit', [
            'activity' => $meeting_activity,
            'locale' => $locale,
        ]);
    }

    public function update(string $locale, Request $request, MeetingActivity $meeting_activity)
    {
        $validated = $request->validate([
            'meeting_activity_name' => ['required', 'string', 'max:255'],
        ]);

        $meeting_activity->update($validated);

        return redirect()
            ->route('meeting-activities.index', $locale)
            ->with('success', __('meeting_activities.updated'));
    }

    public function destroy(string $locale, MeetingActivity $meeting_activity)
    {
        $meeting_activity->delete();

        return redirect()
            ->route('meeting-activities.index', $locale)
            ->with('success', __('meeting_activities.deleted'));
    }
}


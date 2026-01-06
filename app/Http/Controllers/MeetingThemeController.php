<?php

namespace App\Http\Controllers;

use App\Models\MeetingTheme;
use Illuminate\Http\Request;

class MeetingThemeController extends Controller
{
    public function index(string $locale)
    {
        $themes = MeetingTheme::orderBy('theme')->paginate(10);

        return view('meeting_themes.index', compact('themes', 'locale'));
    }

    public function create(string $locale)
    {
        return view('meeting_themes.create', compact('locale'));
    }

    public function store(string $locale, Request $request)
    {
        $validated = $request->validate([
            'theme' => ['required', 'string', 'max:255'],
        ]);

        MeetingTheme::create($validated);

        return redirect()
            ->route('meeting-themes.index', $locale)
            ->with('success', __('meeting_themes.created'));
    }

    public function edit(string $locale, MeetingTheme $meeting_theme)
    {
        return view('meeting_themes.edit', [
            'theme' => $meeting_theme,
            'locale' => $locale,
        ]);
    }

    public function update(string $locale, Request $request, MeetingTheme $meeting_theme)
    {
        $validated = $request->validate([
            'theme' => ['required', 'string', 'max:255'],
        ]);

        $meeting_theme->update($validated);

        return redirect()
            ->route('meeting-themes.index', $locale)
            ->with('success', __('meeting_themes.updated'));
    }

    public function destroy(string $locale, MeetingTheme $meeting_theme)
    {
        $meeting_theme->delete();

        return redirect()
            ->route('meeting-themes.index', $locale)
            ->with('success', __('meeting_themes.deleted'));
    }
}


<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Models\WorkCards;
use Illuminate\Http\Request;

class WorkCardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('work-card.index');
    }

    public function complete()
    {
        return view('work-card.complete');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkCards $workCards)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkCards $workCards)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkCards $workCards)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkCards $workCards)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\CompetencyCards;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompetencyUser;
use Illuminate\Support\Facades\Storage;

class CompetencyUserViewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() 
    {
        //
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function view($locale, $id)
    {
        $competencyUser = CompetencyUser::with(['user', 'competency', 'service'])
            ->where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        return view('management.users.competency-user-view', compact('competencyUser'));
    }
}

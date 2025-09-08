<?php

namespace App\Http\Controllers;

use App\Models\TeachingClass;
use App\Http\Requests\StoreTeachingClassRequest;
use App\Http\Requests\UpdateTeachingClassRequest;
use App\Http\Controllers\Controller;

class TeachingClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return TeachingClass::all();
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
    public function store(StoreTeachingClassRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(TeachingClass $teachingClass)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeachingClass $teachingClass)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeachingClassRequest $request, TeachingClass $teachingClass)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeachingClass $teachingClass)
    {
        //
    }
}

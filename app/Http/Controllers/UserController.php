<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return User::all();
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

<?php

namespace App\Http\Controllers;

use App\Models\Tutor;
use App\Models\User;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = Tutor::with('user')->paginate(15);
        return view('admin.tutors.index', compact('tutors'));
    }

    public function create()
    {
        $users = User::whereDoesntHave('tutor')->get();
        return view('admin.tutors.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:tutors,user_id',
            'bio' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'years_of_experience' => 'nullable|integer|min:0',
            'hourly_rate' => 'required|numeric|min:0',
            'profile_video_url' => 'nullable|url',
            'is_verified' => 'boolean',
            'average_rating' => 'nullable|numeric|min:0|max:5',
            'total_sessions' => 'nullable|integer|min:0',
        ]);

        Tutor::create($validated);

        return redirect()->route('tutors.index')
            ->with('success', 'Tutor created successfully.');
    }

    public function show(Tutor $tutor)
    {
        $tutor->load('user');
        return view('admin.tutors.show', compact('tutor'));
    }

    public function edit(Tutor $tutor)
    {
        $users = User::all();
        return view('admin.tutors.edit', compact('tutor', 'users'));
    }

    public function update(Request $request, Tutor $tutor)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:tutors,user_id,' . $tutor->id,
            'bio' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'years_of_experience' => 'nullable|integer|min:0',
            'hourly_rate' => 'required|numeric|min:0',
            'profile_video_url' => 'nullable|url',
            'is_verified' => 'boolean',
            'average_rating' => 'nullable|numeric|min:0|max:5',
            'total_sessions' => 'nullable|integer|min:0',
        ]);

        $tutor->update($validated);

        return redirect()->route('tutors.index')
            ->with('success', 'Tutor updated successfully.');
    }

    public function destroy(Tutor $tutor)
    {
        $tutor->delete();

        return redirect()->route('tutors.index')
            ->with('success', 'Tutor deleted successfully.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Enum;
use App\Enums\UserRole;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('coordinators', 'teachers')->latest()->get(); // Eager load coordinators and teachers relationships for a clean view

        return Inertia::render('Users/Index', [
            'users' => $users
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', new Enum(UserRole::class)],
            'coordinator_id' => 'nullable|exists:users,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        if ($user->isTeacher() && isset($validated['coordinator_id'])) {
            $user->coordinators()->attach($validated['coordinator_id']);
        }


        return redirect()->back()->with('message', 'User created successfully.');
    }

    public function reassign(Request $request, User $teacher)
    {
        $validated = $request->validate([
            'coordinator_id' => 'required|exists:users,id',
        ]);

        $teacher->coordinators()->sync([$validated['coordinator_id']]);

        return redirect()->back()->with('message', 'Teacher reassigned successfully.');
    }

}

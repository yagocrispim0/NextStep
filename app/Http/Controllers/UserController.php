<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Enum;
use App\Enums\UserRole;
use App\Http\Resources\UserResource;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('coordinators', 'teachers')->latest()->get(); // Eager load coordinators and teachers relationships for a clean view
        $coordinators = User::where('role', UserRole::COORDINATOR)->get();
        $roles = collect(UserRole::cases())
                ->reject(fn($role) => $role === UserRole::ADMIN)
                ->map(fn($role) => [
            'name' => $role->name,
            'value' => $role->value,
        ]);
        
        return Inertia::render('Users/Index', [
            'users' => UserResource::collection($users),
            'coordinators' => $coordinators,
            'roles' => $roles,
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

    public function edit(User $user)
    {
        $coordinators = User::where('role', UserRole::COORDINATOR)->get();

        return Inertia::render('Users/Edit', [
            'user' => $user,
            'coordinators' => $coordinators,
            'roles' => UserRole::cases(), // Pass the enum cases to the view for role selection
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', new Enum(UserRole::class)],
            'coordinator_id' => 'nullable|exists:users,id',
        ]);

        $user->update([
            'role' => $validated['role'],
        ]);

        if ($user->isTeacher()){
            $user->coordinators()->sync($validated['coordinator_id'] ? [$validated['coordinator_id']] : []);
        }

        return redirect()->back()->with('message', 'User updated successfully.');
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

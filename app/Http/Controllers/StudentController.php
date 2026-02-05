<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Enums\UserRole;
use Inertia\Inertia;

class StudentController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $students = match ($user->role) 
        {

            // Admin
            UserRole::ADMIN => Student::with('teacher')->get(),

            // Coordinator
            UserRole::COORDINATOR => Student::whereIn('teacher_id', $user->teachers->pluck('id'))->with('teacher')->get(),

            // Teacher
            UserRole::TEACHER => $user->students()->with('teacher')->get(),

            default => collect(),

        };

        return Inertia::render('Students/Index', [
            'students' => $students,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Students/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'group' => 'required|string|max:255',
            'knowledge_gaps' => 'nullable|string',
            'performance_gaps' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);
        
        // Original code, but the IDE reported an issue
        // $student = Auth::user()->students()->create($validated);
        // New segment:
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $student = $user->students()->create($validated);

        return redirect()->route('students.show', ['student' => $student->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::with('teacher')->findOrFail($id);
        $this->authorize('view', $student);

        $student->load(['meetings' => function ($query) {$query->latest();} , 'teacher']);

        return Inertia::render('Students/Show', [
            'student' => $student,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);

        $this->authorize('update', $student);

        return Inertia::render('Students/Edit', [
            'student' => $student,
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Find the student or fail
        $student = Student::findOrFail($id);

        // Check authorization
        $this->authorize('update', $student);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'group' => 'required|string|max:255',
            'knowledge_gaps' => 'nullable|string',
            'performance_gaps' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $student->update($validated);

        return redirect()->route('students.show', ['student' => $student->id])->with('message', 'Student updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $this->authorize('delete', $student);
        $student->delete();
        return redirect()->route('students.index')->with('message', 'Student deleted successfully.');
    }
}

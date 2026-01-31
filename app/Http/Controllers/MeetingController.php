<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Enums\UserRole;
use App\Models\Meeting;
use Illuminate\Http\Request;

class MeetingController extends Controller
{

    use AuthorizesRequests;

    public function store(Request $request, Meeting $meeting)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'duration_minutes' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $meeting->udpdate($validated);

        return redirect()->back()->with('message', 'Meeting created successfully.');
    }

    public function update(Request $request, Meeting $meeting)
    {
        $this->authorize('update', $meeting);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'duration_minutes' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);
        
        $meeting->update($validated);
        
        return redirect()->back()->with('message', 'Meeting updated successfully.');
    }

    public function destroy(Meeting $meeting)
    {
        $this->authorize('delete', $meeting);

        $meeting->delete();

        return redirect()->back()->with('message', 'Meeting deleted successfully.');
    }
     
}

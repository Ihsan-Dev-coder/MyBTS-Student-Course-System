<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function home()
    {
        $user = Auth::user();
        $totalCourses = Course::where('field', $user->field)->count();
        $totalAssignments = Assignment::whereHas('course', function($q) use ($user) {
            $q->where('field', $user->field);
        })->count();

        return view('student.home', compact('totalCourses', 'totalAssignments'));
    }

    public function courses()
    {
        $user = Auth::user();
        $courses = Course::where('field', $user->field)->get();
        return view('student.courses', compact('courses'));
    }

    public function assignments()
    {
        $user = Auth::user();
        $assignments = Assignment::whereHas('course', function($q) use ($user) {
            $q->where('field', $user->field);
        })->with('course')->get();
        return view('student.assignments', compact('assignments'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('student.profile', compact('user'));
    }

    public function changePasswordForm()
{
    return view('student.change_password');
}

public function changePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
    ]);

    $user = Auth::user();

    if(!\Hash::check($request->current_password, $user->password)) {
        return back()->with('error', 'Current password is incorrect!');
    }

    $user->update(['password' => bcrypt($request->new_password)]);

    return redirect('/student/profile')->with('success', 'Password changed successfully!');
}
}
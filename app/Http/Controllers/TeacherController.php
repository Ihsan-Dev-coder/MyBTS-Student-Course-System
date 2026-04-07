<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Assignment;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function home()
    {
        $user = Auth::user();
        $totalCourses = Course::where('teacher_name', $user->username)->count();
        return view('teacher.home', compact('totalCourses'));
    }

    public function courses()
    {
        $user = Auth::user();
        $courses = Course::where('teacher_name', $user->username)->get();
        return view('teacher.courses', compact('courses'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'field' => 'required',
            'description' => 'required',
        ]);

        $file = null;
        if($request->hasFile('file')) {
            $file = $request->file('file')->store('course_files', 'public');
        }

        Course::create([
            'name' => $request->name,
            'teacher_name' => Auth::user()->username,
            'field' => $request->field,
            'description' => $request->description,
            'file' => $file,
        ]);

        return redirect('/teacher/courses')->with('success', 'Course added successfully!');
    }

    public function editCourse($id)
    {
        $course = Course::findOrFail($id);
        return view('teacher.edit_course', compact('course'));
    }

    public function updateCourse(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $course->update($request->except(['_token', '_method', 'file']));

        if($request->hasFile('file')) {
            $file = $request->file('file')->store('course_files', 'public');
            $course->update(['file' => $file]);
        }

        return redirect('/teacher/courses')->with('success', 'Course updated successfully!');
    }

    public function assignments()
    {
        $user = Auth::user();
        $assignments = Assignment::where('teacher_name', $user->username)->with('course')->get();
        $courses = Course::where('teacher_name', $user->username)->get();
        return view('teacher.assignments', compact('assignments', 'courses'));
    }

    public function storeAssignment(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'course_id' => 'required',
            'due_date' => 'required',
        ]);

        $file = null;
        if($request->hasFile('file_path')) {
            $file = $request->file('file_path')->store('assignments', 'public');
        }

        Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'teacher_name' => Auth::user()->username,
            'due_date' => $request->due_date,
            'file_path' => $file,
        ]);

        return redirect('/teacher/assignments')->with('success', 'Assignment added successfully!');
    }

    public function editAssignment($id)
    {
        $assignment = Assignment::findOrFail($id);
        $courses = Course::where('teacher_name', Auth::user()->username)->get();
        return view('teacher.edit_assignment', compact('assignment', 'courses'));
    }

    public function updateAssignment(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);
        $assignment->update($request->except(['_token', '_method', 'file_path']));

        if($request->hasFile('file_path')) {
            $file = $request->file('file_path')->store('assignments', 'public');
            $assignment->update(['file_path' => $file]);
        }

        return redirect('/teacher/assignments')->with('success', 'Assignment updated successfully!');
    }

    public function profile()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();
        return view('teacher.profile', compact('user', 'teacher'));
    }
}
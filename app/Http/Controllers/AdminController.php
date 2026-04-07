<?php

namespace App\Http\Controllers;
use App\Mail\StudentAccepted;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Admission;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function home()
    {
        $totalTeachers = Teacher::count();
        $totalStudents = User::where('usertype', 'student')->count();
        $totalAdmissions = Admission::count();
        return view('admin.home', compact('totalTeachers', 'totalStudents', 'totalAdmissions'));
    }

    public function students()
    {
        $students = User::where('usertype', 'student')->get();
        return view('admin.students', compact('students'));
    }

    public function editStudent($id)
    {
        $student = User::findOrFail($id);
        return view('admin.edit_student', compact('student'));
    }

    public function updateStudent(Request $request, $id)
    {
        $student = User::findOrFail($id);
        $student->update($request->except(['_token', '_method', 'password']));
        if($request->password) {
            $student->update(['password' => bcrypt($request->password)]);
        }
        return redirect('/admin/students')->with('success', 'Student updated successfully!');
    }

    public function deleteStudent($id)
    {
        User::findOrFail($id)->delete();
        return redirect('/admin/students')->with('success', 'Student deleted successfully!');
    }

    public function teachers()
    {
        $teachers = Teacher::all();
        return view('admin.teachers', compact('teachers'));
    }

    public function createTeacher()
    {
        return view('admin.create_teacher');
    }

    public function storeTeacher(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        $image = null;
        if($request->hasFile('image')) {
            $image = $request->file('image')->store('teachers', 'public');
        }

        Teacher::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $image,
        ]);

        return redirect('/admin/teachers')->with('success', 'Teacher added successfully!');
    }

    public function editTeacher($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('admin.edit_teacher', compact('teacher'));
    }

    public function updateTeacher(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->update($request->except(['_token', '_method', 'image']));

        if($request->hasFile('image')) {
            $image = $request->file('image')->store('teachers', 'public');
            $teacher->update(['image' => $image]);
        }

        return redirect('/admin/teachers')->with('success', 'Teacher updated successfully!');
    }

    public function admissions()
    {
        $admissions = Admission::all();
        return view('admin.admissions', compact('admissions'));
    }
    public function acceptAdmission($id)
{
    $admission = Admission::findOrFail($id);
    return view('admin.accept_admission', compact('admission'));
}

public function confirmAdmission(Request $request, $id)
{
    $admission = Admission::findOrFail($id);

    // Check if email already exists
    if(User::where('email', $admission->email)->exists()) {
        return redirect('/admin/admissions')->with('error', $admission->name . ' already has an account!');
    }

    $password = $request->password;

    User::create([
        'username' => $admission->name,
        'email'    => $admission->email,
        'phone'    => $admission->phone,
        'field'    => $admission->field,
        'usertype' => 'student',
        'password' => bcrypt($password),
    ]);

    // Send welcome email
    Mail::to($admission->email)->send(new StudentAccepted(
        $admission->name,
        $admission->email,
        $password,
        $admission->field
    ));

    $admission->delete();

    return redirect('/admin/students')->with('success', $admission->name . ' has been accepted and email sent!');
}
}
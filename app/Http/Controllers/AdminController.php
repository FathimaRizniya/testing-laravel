<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Show admin login page
    public function showLogin()
    {
        return view('adminLogin');
    }

    // Handle admin login form
    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        // Check admin credentials
        if ($username === 'admin' && $password === 'password') {
            $request->session()->put('admin_logged_in', true);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // Show admin dashboard
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect('/admin/login');
        }

        $students = User::with('courses')->get();
        return view('adminDashboard', compact('students'));
    }

    // Admin logout
    public function logout(Request $request)
    {
        $request->session()->forget('admin_logged_in');
        return redirect('/admin/login');
    }

public function showAddStudentForm()
{
    return view('addStudent'); // Blade view for the form
}

// Handle the form submission
public function storeStudent(Request $request)
{
    // Validate the form
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:5|confirmed',

         // Course fields optional
        'course_name'  => 'nullable|string|max:255',
        'department'   => 'nullable|string|max:255',
        'duration'     => 'nullable|string|max:100',
        'phone_number' => 'nullable|string|max:20',
        'address'      => 'nullable|string|max:255',
    ]);

    // Create the student
    $student = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // If course details are provided, create a related course
    if ($request->course_name) {
        $student->courses()->create([
            'course_name'  => $request->course_name,
            'department'   => $request->department,
            'duration'     => $request->duration,
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
        ]);
    }

    return redirect('/admin/dashboard')->with('success', 'Student added successfully!');
}

// Show Edit Form
public function edit($id)
{
    $student = User::with('courses')->findOrFail($id);
    return view('editStudent', compact('student'));
}

// Update Student Details
public function update(Request $request, $id)
{
    $student = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $student->id,
        'course_name' => 'nullable|string|max:255',
        'department' => 'nullable|string|max:255',
        'duration' => 'nullable|string|max:100',
        'phone_number' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
    ]);

    // Update student info
    $student->update([
        'name' => $request->name,
        'email' => $request->email,
    ]);

    // Update course info (if exists)
    $course = $student->courses->first();
    if ($course) {
        $course->update([
            'course_name'  => $request->course_name,
            'department'   => $request->department,
            'duration'     => $request->duration,
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
        ]);
    }


    return redirect('/admin/dashboard')->with('success', 'Student updated successfully!');
}

// Delete Student
public function delete($id)
{
    $student = User::findOrFail($id);
    $student->courses()->delete(); // Delete related courses
    $student->delete();

    return redirect('/admin/dashboard')->with('success', 'Student deleted successfully!');
}
}

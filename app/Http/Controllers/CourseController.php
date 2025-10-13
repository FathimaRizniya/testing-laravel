<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;





class CourseController extends Controller
{
    // Show course registration form
    public function showForm()
    {
        return view('courseRegister');
    }

    // Store course data
    public function store(Request $request)
    {
        $request->validate([
            'course_name'   => 'required|string|max:255',
            'department'    => 'required|string|max:255',
            'duration'      => 'required|string|max:100',
            'phone_number'  => 'required|string|max:20',
            'address'       => 'required|string|max:255',
        ]);

        Course::create([
            'user_id'      => Auth::id(),
            'course_name'  => $request->course_name,
            'department'   => $request->department,
            'duration'     => $request->duration,
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
        ]);

        return redirect('/dashboard')->with('success', 'Course registered successfully!');
    }

    
}

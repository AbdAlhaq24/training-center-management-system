<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function index() {
        $Students = Student::with('course')->get();

        return view('students.index',compact('Students'));
    }

    public function add() {
        $Courses = Course::get();
        return view('students.add', compact('Courses'));
    }

    public function create(Request $request) {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:students,email',
            'phone'     => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
        ]);
        Student::create($data);
        return redirect()->route('students.index')->with('success','students added successfuly');
    }
    public function delete($id) {
        $data = Student::findOrFail($id);
        $data->delete();
        return redirect()->route('students.index')->with('success','students deleted successfuly');
    }
}

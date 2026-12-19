<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CoursesController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('students')->get();
        return view('courses.index', compact('courses'));
    }

    public function add() {
        return view('courses.add');
    }

    public function create(Request $request) {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'description' => 'nullable|string',
            'price'=>'required|numeric|min:0',
            'duration'=>'required|integer|min:1',
        ]);
        Course::create($data);
        return redirect()->route('courses.index')->with('success','course added successfuly');
    }

    public function delete($id) {
        $data = Course::findOrFail($id);
        $data->delete();
        return redirect()->route('courses.index')->with('success','course deleted successfuly');
    }
}

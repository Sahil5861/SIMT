<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CoursesController extends Controller
{
    public function index()
    {
        $courses = Course::orderBy('created_at', 'desc')->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.add');
    }

    public function edit($id)
    {
        $id = base64_decode($id);
        $course = Course::where('id', $id)->first();
        return view('admin.courses.add', compact('course'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'short_name'        => 'required|string|max:100',
            'short_description' => 'nullable|string',
            'fees_amount'       => 'required|numeric|min:0',
            'amount_in_words'   => 'required',
            'status'            => 'required|in:0,1',
        ]);

        if (!empty($request->id)) {

            // UPDATE
            $course = Course::findOrFail($request->id);

            $course->update([
                'name'              => $request->name,
                'short_name'        => $request->short_name,
                'short_description' => $request->short_description,
                'fees_amount'       => $request->fees_amount,
                'amount_in_words'   => $request->amount_in_words,
                'status'            => $request->status,
            ]);

            return redirect()->back()->with('message', 'Course updated successfully');
        } else {

            // CREATE
            Course::create([
                'name'              => $request->name,
                'short_name'        => $request->short_name,
                'short_description' => $request->short_description,
                'fees_amount'       => $request->fees_amount,
                'amount_in_words'   => $request->amount_in_words,
                'status'            => $request->status,
            ]);

            return redirect()->back()->with('message', 'Course added successfully');
        }
    }

    public function destroy($id)
    {
        $course = Course::where('id', $id)->first();

        if ($course) {
            $course->delete();
        }
        return redirect()->back()->with('message', 'Course deleted successfully!');
    }
}

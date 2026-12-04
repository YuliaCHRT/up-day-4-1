<?php

namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('applications.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'start_date'     => 'required|date',
            'payment_method' => 'required',
        ]);

        auth()->user()->applications()->create([
            'course_id'      => $request->course_id,
            'start_date'     => $request->start_date,
            'payment_method' => $request->payment_method,
            'status'         => 'new',
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка отправлена!');
    }
}

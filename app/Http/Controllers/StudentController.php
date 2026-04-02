<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\Student;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        $students = Student::with('school')->get();
        return view('student.index', compact('students'));
    }

    public function create()
    {
        $schools = School::all();
        $classes = Classes::all();
        $users = User::all();
        return view('student.create', compact('schools','classes','users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'school_id' => 'required|exists:schools,id',
            'class_id' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'address' => 'required',
            'phone' => 'required',
        ]);

        Student::create($request->only([
            'user_id', 'school_id', 'class_id',
            'first_name', 'last_name', 'birth_date',
            'gender', 'address', 'phone'
        ]));

        return redirect()->route('students.index');
    }

    public function show(Student $student)
    {
        $student->load('school');
        return view('student.show', compact('student'));
    }


    public function edit(Student $student)
    {
        $schools = School::all();
        $classes = Classes::all();
        $users = User::all();
        return view('student.edit', compact('student', 'schools', 'classes','users'));
    }


    public function update(Request $request, Student $student)
    {
        $request->validate([
            'user_id' => 'required',
            'school_id' => 'required|exists:schools,id',
            'class_id' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'address' => 'required',
            'phone' => 'required',
        ]);

        $student->update($request->only([
            'user_id', 'school_id', 'class_id',
            'first_name', 'last_name', 'birth_date',
            'gender', 'address', 'phone'
        ]));

        return redirect()->route('students.index');
    }


    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index');
    }
}

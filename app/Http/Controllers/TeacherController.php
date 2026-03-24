<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherController extends Controller
{

    public function index()
    {
        $teachers = Teacher::all();
        return view('teacher.index', compact('teachers'));
    }


    public function create()
    {
        $subjects = Subject::all();
        $users = User::all();
        $schools = School::all();
        return view('teacher.create', compact('subjects','users','schools'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|string',
            'school_id' => 'required|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'subject_id' => 'required|integer',
            'phone' => 'required|string',
            'experience' => 'required|string',
        ]);

        Teacher::create($request->only([
            'user_id', 'school_id', 'first_name', 'last_name', 'subject_id', 'phone', 'experience'
        ]));

        return redirect()->route('teachers.index');
    }
      public function show(Teacher $teacher)
      {
          return view('teacher.show', compact('teacher'));
      }

    public function edit(Teacher $teacher)
    {
        $subjects = Subject::all();
        $users = User::all();
        $schools = School::all();
        return view('teacher.edit', compact('teacher', 'subjects','users','schools'));
    }


    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'user_id' => 'required|string',
            'school_id' => 'required|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'subject_id' => 'required|integer',
            'phone' => 'required|string',
            'experience' => 'required|string',
        ]);

        $teacher->update($request->only([
            'user_id', 'school_id', 'first_name', 'last_name', 'subject_id', 'phone', 'experience'
        ]));

        return redirect()->route('teachers.index');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index');
    }
}

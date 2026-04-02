<?php

namespace App\Http\Controllers;

use App\Models\Grad;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradController extends Controller
{
    public function index()
    {
        $grads = Grad::with(['student', 'teacher', 'subject'])->get();
        return view('grad.index', compact('grads'));
    }

    public function create()
    {
        $students = Student::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        return view('grad.create', compact('students', 'teachers', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'grade'      => 'required|string|max:5',
            'date'       => 'required|date',
            'comment'    => 'nullable|string|max:255',
        ]);

        Grad::create($request->only([
            'student_id', 'subject_id', 'teacher_id', 'grade', 'date', 'comment'
        ]));

        return redirect()->route('grads.index');
    }

    public function edit(Grad $grad)
    {
        $students = Student::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        return view('grad.edit', compact('grad', 'students', 'teachers', 'subjects'));
    }

    public function update(Request $request, Grad $grad)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'grade'      => 'required|string|max:5',
            'date'       => 'required|date',
            'comment'    => 'nullable|string|max:255',
        ]);

        $grad->update($request->only([
            'student_id', 'subject_id', 'teacher_id', 'grade', 'date', 'comment'
        ]));

        return redirect()->route('grads.index');
    }

    public function destroy(Grad $grad)
    {
        $grad->delete();
        return redirect()->route('grads.index');
    }

    public function show(Grad $grad)
    {
        return view('grad.show', compact('grad'));
    }
}

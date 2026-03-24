<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\Lesson;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::all();
        return view('lesson.index', compact('lessons'));
    }
    public function create()
    {
        $classes = Classes::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('lesson.create',compact('classes','subjects','teachers'));
    }
    public function store(Request $request)
    {
        $lesson = new Lesson();
        $request->validate([
            'class_id'=>'required',
            'subject_id'=>'required',
            'teacher_id'=>'required',
            'day_of_week'=>'required',
            'start_time'=>'required',
            'end_time'=>'required',
        ]);
        Lesson::create([
            'class_id'=>$request->class_id,
            'subject_id'=>$request->subject_id,
            'teacher_id'=>$request->teacher_id,
            'day_of_week'=>$request->day_of_week,
            'start_time'=>$request->start_time,
            'end_time'=>$request->end_time,
        ]);
        return redirect()->route('lessons.index');
    }
    public function show(Lesson $lesson)
    {
        return view('lesson.show', compact('lesson'));
    }
    public function edit(Lesson $lesson)
    {
        $classes = Classes::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('lesson.edit', compact('lesson','classes','subjects','teachers'));
    }
    public function update(Request $request, Lesson $lesson)
    {
        $request->validate([
            'class_id'=>'required',
            'subject_id'=>'required',
            'teacher_id'=>'required',
            'day_of_week'=>'required',
            'start_time'=>'required',
            'end_time'=>'required',
        ]);
       $lesson->update([
          'class_id'=>$request->class_id,
           'subject_id'=>$request->subject_id,
           'teacher_id'=>$request->teacher_id,
           'day_of_week'=>$request->day_of_week,
           'start_time'=>$request->start_time,
           'end_time'=>$request->end_time,
       ]);
       return redirect()->route('lessons.index');
    }
    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('lessons.index');
    }
}

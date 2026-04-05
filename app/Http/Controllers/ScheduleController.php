<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['class', 'subject', 'teacher'])->get();
        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $classes = Classes::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('schedules.create', compact('classes', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        Schedule::create($request->all());
        return redirect()->route('schedules.index');
    }

    public function show(Schedule $schedule)
    {
        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        $classes = Classes::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('schedules.edit', compact('schedule', 'classes', 'subjects', 'teachers'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $schedule->update($request->all());
        return redirect()->route('schedules.index');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index');
    }
}

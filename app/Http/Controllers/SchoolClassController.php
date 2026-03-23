<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\School;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::all();
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $schools = School::all();
        return view('classes.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'teacher_id' => 'required|integer',
            'year' => 'required|string|max:10',
        ]);

        SchoolClass::create($request->all());

        return redirect()->route('classes.index');
    }

    public function show(SchoolClass $class)
    {
        return view('classes.show', compact('class'));
    }

    public function edit(SchoolClass $class)
    {
        $schools = School::all();
        return view('classes.edit', compact('class', 'schools'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'teacher_id' => 'required|integer',
            'year' => 'required|string|max:10',
        ]);

        $class->update($request->all());

        return redirect()->route('classes.index');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();
        return redirect()->route('classes.index');
    }
}

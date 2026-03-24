<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\School;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassesController extends Controller
{
    // Показ всех классов
    public function index()
    {
        $classes = Classes::all();
        return view('classes.index', compact('classes'));
    }

    // Форма создания нового класса
    public function create()
    {
        // Получаем все школы и учителей
        $schools = School::all();
        $teachers = Teacher::all();

        return view('classes.create', compact('schools', 'teachers'));
    }

    // Сохранение нового класса
    public function store(Request $request)
    {
        $request->validate([
            'school_id' => 'required|integer|exists:schools,id',
            'name' => 'required|string|max:255',
            'teacher_id' => 'required|integer|exists:teachers,id',
            'year' => 'required|string|max:10',
        ]);

        $data = $request->only(['school_id','name','teacher_id','year']);
        $data['school_id'] = (int)$data['school_id'];
        $data['teacher_id'] = (int)$data['teacher_id'];

        Classes::create($data);

        return redirect()->route('classes.index');
    }

    // Показ отдельного класса
    public function show(Classes $class)
    {
        return view('classes.show', compact('class'));
    }

    // Форма редактирования класса
    public function edit(Classes $class)
    {
        $schools = School::all();
        $teachers = Teacher::all();
        return view('classes.edit', compact('class', 'schools', 'teachers'));
    }

    // Обновление класса
    public function update(Request $request, Classes $class)
    {
        $request->validate([
            'school_id' => 'required|integer|exists:schools,id',
            'name' => 'required|string|max:255',
            'teacher_id' => 'required|integer|exists:teachers,id',
            'year' => 'required|string|max:10',
        ]);

        $data = $request->only(['school_id','name','teacher_id','year']);
        $data['school_id'] = (int)$data['school_id'];
        $data['teacher_id'] = (int)$data['teacher_id'];

        $class->update($data);

        return redirect()->route('classes.index');
    }

    public function destroy(Classes $class)
    {
        $class->delete();
        return redirect()->route('classes.index');
    }
}

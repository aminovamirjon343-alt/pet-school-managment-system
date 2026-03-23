<?php

namespace App\Http\Controllers;

use App\Models\Classes;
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
        return view('classes.create');
    }

    // Сохранение нового класса
    public function store(Request $request)
    {
        $request->validate([
            'school_id' => 'required',
            'name' => 'required',
            'teacher_id' => 'required',
            'year' => 'required',
        ]);

        Classes::create($request->only(['school_id','name','teacher_id','year']));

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
        return view('classes.edit', compact('class'));
    }

    // Обновление класса
    public function update(Request $request, Classes $class)
    {
        $request->validate([
            'school_id' => 'required',
            'name' => 'required',
            'teacher_id' => 'required',
            'year' => 'required',
        ]);

        $class->update($request->only(['school_id','name','teacher_id','year']));

        return redirect()->route('classes.index');
    }

    // Удаление класса
    public function destroy(Classes $class)
    {
        $class->delete();
        return redirect()->route('classes.index');
    }
}

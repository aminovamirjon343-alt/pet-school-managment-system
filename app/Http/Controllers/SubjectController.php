<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // Список всех предметов
    public function index()
    {
        $subjects = Subject::all();
        return view('subject.index', compact('subjects'));
    }

    // Форма добавления нового предмета
    public function create()
    {
        return view('subject.create');
    }

    // Сохранение нового предмета
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Subject::create($request->only('name', 'description'));

        return redirect()->route('subjects.index')->with('success', 'Предмет успешно добавлен!');
    }

    public function show(Subject $subject)
    {
        return view('subject.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        return view('subject.edit', compact('subject'));
    }

    // Обновление предмета
    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $subject->update($request->only('name', 'description'));

        return redirect()->route('subjects.index')->with('success', 'Предмет успешно обновлён!');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Предмет успешно удалён!');
    }
}

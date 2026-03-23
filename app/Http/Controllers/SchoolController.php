<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class SchoolController extends Controller
{

    public function index()
    {
        $schools = School::all();
        return view('school.index', compact('schools'));
    }

    public function create()
    {

        return view('school.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'region' => 'required',
            'city' => 'required',
            'address' => 'required',
            'director_name' => 'required',
            'phone' => 'required',
        ]);

        School::create([
            'name' => $request->name,
            'region' => $request->region,
            'city' => $request->city,
            'address' => $request->address,
            'director_name' => $request->director_name,
            'phone' => $request->phone,
        ]);

        return redirect()->route('schools.index');
    }

    // просмотр одной записи
    public function show(School $school)
    {
        return view('school.show', compact('school'));
    }

    // форма редактирования
    public function edit(School $school)
    {
        return view('school.edit', compact('school'));
    }

    // обновление
    public function update(Request $request, School $school)
    {
        $request->validate([
            'name' => 'required',
            'region' => 'required',
            'city' => 'required',
            'address' => 'required',
            'director_name' => 'required',
            'phone' => 'required',
        ]);

        $school->update([
            'name' => $request->name,
            'region' => $request->region,
            'city' => $request->city,
            'address' => $request->address,
            'director_name' => $request->director_name,
            'phone' => $request->phone,
        ]);

        return redirect()->route('schools.index');
    }

    // удаление
    public function destroy(School $school)
    {
        $school->delete();
        return redirect()->route('schools.index');
    }
//    public function class()
//    {
//        return $this->belongsTo(SchoolClass::class);
//    }
}

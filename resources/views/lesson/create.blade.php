@extends('layouts.app')

@section('content')
    <h1>Students</h1>
@endsection
<form action="{{route('lessons.store')}}" method="post">
    @csrf

    <label>Class_id</label>
    <select name="class_id" required>
        <option value="">-- Выберите  --</option>
        @foreach($classes as $class)
            <option value="{{ $class->id }}">{{ $class->name }}</option>
        @endforeach
    </select><br>
    <label>Subject_id</label>
    <select name="subject_id" required>
        <option value="">-- Выберите  --</option>
        @foreach($subjects as $subject)
            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
        @endforeach
    </select><br>
    <label>Teacher</label>
    <select name="teacher_id" required>
        <option value="">-- Выберите --</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">
                {{ $teacher->first_name . ' ' . $teacher->last_name }}
            </option>
        @endforeach
    </select><br>
    <input type="text" name="day_of_week"><br>
    <label>Начало Урок</label>
    <input type="time" name="start_time"><br>

    <label>Коней Урок</label>
    <input type="time" name="end_time">

    <button type="submit">Save</button>
</form>

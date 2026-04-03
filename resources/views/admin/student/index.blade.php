@extends('layouts.admin')

@section('content')
    <h2 style="color:white;">INDEX WORKS</h2>
@endsection
<a href="{{ route('students.create') }}">+ Добавить</a>

<table border="1">
    <tr>
        <th>Id</th>
        <th>User</th>
        <th>School</th>
        <th>Class</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Birth Date</th>
        <th>Gender</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Actions</th>
        <th>Created</th>
        <th>Updated</th>
    </tr>
    @foreach($students as $index => $student)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $student->user ? $student->user->name : '-' }}</td>
            <td>{{ $student->school ? $student->school->name : '-' }}</td>
            <td>{{ $student->class ? $student->class->name : '-' }}</td>
            <td>{{ $student->first_name }}</td>
            <td>{{ $student->last_name }}</td>
            <td>{{ $student->birth_date }}</td>
            <td>{{ $student->gender }}</td>
            <td>{{ $student->address }}</td>
            <td>{{ $student->phone }}</td>
            <td>
                <a href="{{ route('students.edit', $student) }}">Редактировать</a>
                <a href="{{ route('students.show', $student) }}">Показать</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
            <td>{{ $student->created_at ? $student->created_at->format('d.m.Y H:i') : '-' }}</td>
            <td>{{ $student->updated_at ? $student->updated_at->format('d.m.Y H:i') : '-' }}</td>
        </tr>
    @endforeach
</table>

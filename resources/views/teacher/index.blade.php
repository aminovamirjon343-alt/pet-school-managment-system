<a href="{{ route('teachers.create') }}">+ Add Teacher</a>

<table border="1">
    <tr>
        <th>ID</th>
{{--        <th>User ID</th>--}}
        <th>School ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Subject</th>
        <th>Phone</th>
        <th>Experience</th>
        <th>Actions</th>
{{--        <th>Time</th>--}}
{{--        <th>Обнавлён</th>--}}
    </tr>

    @foreach($teachers as $index => $teacher)
        <tr>
            <td>{{$index + 1}}</td>
{{--            <td>{{ $teacher->user_id }}</td>--}}
            <td>{{ $teacher->school ? $teacher->school->name : '-' }}</td>
            <td>{{ $teacher->first_name }}</td>
            <td>{{ $teacher->last_name }}</td>
            <td>{{ $teacher->subject }}</td>
            <td>{{ $teacher->phone }}</td>
            <td>{{ $teacher->experience }}</td>
            <td>
                <a href="{{ route('teachers.edit', $teacher) }}">Edit</a>
                <a href="{{route('teachers.show' ,$teacher)}}">Показать</a>
                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>

            </td>
{{--            <td>{{ $teacher->created_at ? $teacher->created_at->format('d.m.Y H:i') : '' }}</td>--}}
{{--            <td>{{ $teacher->updated_at ? $teacher->updated_at->format('d.m.Y H:i') : '' }}</td>--}}
        </tr>
    @endforeach
</table>

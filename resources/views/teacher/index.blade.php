<a href="{{ route('teachers.create') }}">+ Add Teacher</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>User ID</th>
        <th>School ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Subject</th>
        <th>Phone</th>
        <th>Experience</th>
        <th>Actions</th>
    </tr>

    @foreach($teachers as $teacher)
        <tr>
            <td>{{$teacher->id}}</td>
            <td>{{ $teacher->user_id }}</td>
            <td>{{ $teacher->school_id }}</td>
            <td>{{ $teacher->first_name }}</td>
            <td>{{ $teacher->last_name }}</td>
            <td>{{ $teacher->subject }}</td>
            <td>{{ $teacher->phone }}</td>
            <td>{{ $teacher->experience }}</td>
            <td>
                <a href="{{ route('teachers.edit', $teacher) }}">Edit</a>

                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

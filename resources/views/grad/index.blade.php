<a href="{{ route('grads.create') }}">+ Добавить</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Subject</th>
        <th>Teacher</th>
        <th>Grade</th>
        <th>Date</th>
        <th>Comment</th>
        <th>Actions</th>
        <th>Created</th>
        <th>Updated</th>
    </tr>

    @foreach($grads as $index => $grad)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $grad->student ? $grad->student->last_name . ' ' . $grad->student->first_name : '-' }}</td>
            <td>{{ $grad->subject->name ?? '-' }}</td>
            <td>{{ $grad->teacher ? $grad->teacher->last_name . ' ' . $grad->teacher->first_name : '-' }}</td>
            <td>{{ $grad->grade }}</td>
            <td>{{ $grad->date }}</td>
            <td>{{ $grad->comment }}</td>
            <td>
                <a href="{{ route('grads.edit', $grad->id) }}">Edit</a>
                <a href="{{ route('grads.show', $grad) }}">Show</a>
                <form action="{{ route('grads.destroy', $grad->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
            <td>{{ $grad->created_at?->format('d.m.Y H:i') }}</td>
            <td>{{ $grad->updated_at?->format('d.m.Y H:i') }}</td>
        </tr>
    @endforeach
</table>

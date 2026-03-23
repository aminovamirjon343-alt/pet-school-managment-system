<a href="{{ route('subjects.create') }}">+ Добавить</a>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    @foreach($subjects as $subject)
        <tr>
            <td>{{ $subject->name }}</td>
            <td>{{ $subject->description }}</td>
            <td>
                <a href="{{ route('subjects.edit', $subject) }}">Редактировать</a>

                <form action="{{ route('subjects.destroy', $subject) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

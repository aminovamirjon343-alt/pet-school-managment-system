<a href="{{ route('classes.create') }}">+Добавить</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Школа</th>
        <th>Название</th>
        <th>Учитель</th>
        <th>Год</th>
        <th>Действия</th>
        <th>create_at</th>
        <th>update_at</th>
    </tr>
    @foreach($classes as $class)
        <tr>
            <td>{{ $class->id }}</td>
            <td>{{ $class->school_id }}</td>
            <td>{{ $class->name }}</td>
            <td>{{ $class->teacher_id }}</td>
            <td>{{ $class->year }}</td>
            <td>

                <a href="{{ route('classes.edit', $class->id) }}">Редактировать</a>
                <a href="{{route('classes.show' ,$class)}}">Показать</a>

                <form action="{{ route('classes.destroy', $class->id) }}" method="post" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
            <td>{{ $class->created_at ? $class->created_at->format('d.m.Y H:i') : '' }}</td>
            <td>{{ $class->updated_at ? $class->updated_at->format('d.m.Y H:i') : '' }}</td>
        </tr>
    @endforeach
</table>

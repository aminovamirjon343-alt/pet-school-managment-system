<a href="{{ route('users.create') }}">+ Добавить</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Phone</th>
        <th>Actions</th>
        <th>Time</th>
        <th>Обнавить</th>
    </tr>

    @foreach($users as $index => $user)
        <tr>
            <td>{{$index + 1}}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>{{ $user->phone }}</td>
            <td>
                <a href="{{ route('users.edit', $user) }}">Редактировать</a>
                <a href="{{route('users.show' , $user)}}">Показать</a>
                <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
            <td>{{ $user->created_at ? $user->created_at->format('d.m.Y H:i') : '' }}</td>
            <td>{{ $user->updated_at ? $user->updated_at->format('d.m.Y H:i') : '' }}</td>
        </tr>
    @endforeach
</table>

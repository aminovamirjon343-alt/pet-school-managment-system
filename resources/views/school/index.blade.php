<a href="{{ route('schools.create') }}">+ Добавить</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Region</th>
        <th>City</th>
        <th>Address</th>
        <th>Director_Name</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    @foreach($schools as $school)
        <tr>
            <td>{{$school->id}}</td>
            <td>{{ $school->name }}</td>
            <td>{{ $school->region }}</td>
            <td>{{ $school->city }}</td>
            <td>{{ $school->address }}</td>
            <td>{{ $school->director_name }}</td>
            <td>{{ $school->phone }}</td>
            <td>
                <a href="{{ route('schools.edit', $school) }}">Редактировать</a>

                <form action="{{ route('schools.destroy', $school) }}"
                      method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

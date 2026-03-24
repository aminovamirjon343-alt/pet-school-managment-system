    <h1>Информация о школе: {{ $school->name }}</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <td>{{ $school->id }}</td>
        </tr>
        <tr>
            <th>Название</th>
            <td>{{ $school->name }}</td>
        </tr>
        <tr>
            <th>Регион</th>
            <td>{{ $school->region }}</td>
        </tr>
        <tr>
            <th>Город</th>
            <td>{{ $school->city }}</td>
        </tr>
        <tr>
            <th>Адрес</th>
            <td>{{ $school->address }}</td>
        </tr>
        <tr>
            <th>Директор</th>
            <td>{{ $school->director_name }}</td>
        </tr>
        <tr>
            <th>Телефон</th>
            <td>{{ $school->phone }}</td>
        </tr>
        <tr>
            <th>Создано</th>
            <td>{{ $school->created_at ? $school->created_at->format('d.m.Y H:i') : '' }}</td>
        </tr>
        <tr>
            <th>Обновлено</th>
            <td>{{ $school->updated_at ? $school->updated_at->format('d.m.Y H:i') : '' }}</td>
        </tr>
    </table>

    <br>

    <a href="{{ route('schools.edit', $school->id) }}">Редактировать</a> |
    <a href="{{ route('schools.index') }}">Назад к списку школ</a>


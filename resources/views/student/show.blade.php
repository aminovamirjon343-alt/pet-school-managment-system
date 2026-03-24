<h1>Информация о учинике {{$student->user_id}}</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <td>{{$student->id}}</td>
    </tr>
    <tr>
        <th>Имя</th>
        <td>{{$student->first_name}}</td>
    </tr>
    <tr>
        <th>Фамилия</th>
        <td>{{$student->last_name}}</td>
    </tr>
    <tr>
        <th>Дата</th>
        <td>{{$student->birth_date}}</td>
    </tr>
    <tr>
        <th>Gender</th>
        <td>{{$student->gender}}</td>
    </tr>
    <tr>
        <th>Адрес</th>
        <td>{{$student->address}}</td>
    </tr>
    <tr>
        <th>Tel</th>
        <td>{{$student->phone}}</td>
    </tr>
    <tr>
        <th>Создано</th>
        <td>{{ $student->created_at ? $student->created_at->format('d.m.Y H:i') : '' }}</td>
    </tr>
    <tr>
        <th>Обновлено</th>
        <td>{{ $student->updated_at ? $student->updated_at->format('d.m.Y H:i') : '' }}</td>
    </tr>
</table><br>
<a href="{{route('students.index')}}">Назад</a><br>
<a href="{{route('students.create')}}">Изменять</a>

<h2>Информация о учитель {{$teacher->first_name}}</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <td>{{$teacher->id}}</td>
    </tr>
{{--    <tr>--}}
{{--        <th>Last_Name</th>--}}
{{--        <td>{{$teacher->user_id}}</td>--}}
{{--    </tr>--}}
    <tr>
        <th>First_name</th>
        <td>{{$teacher->first_name}}</td>
    </tr>
    <tr>
        <th>Subject</th>
        <td>{{$teacher->subject}}</td>
    </tr>
    <tr>
        <th>Tel</th>
        <td>{{$teacher->phone}}</td>
    </tr>
    <tr>
        <th>Experience</th>
        <td>{{$teacher->experience}}</td>
    </tr>
    <tr>
    <th>Создано</th>
    <td>{{ $teacher->created_at ? $teacher->created_at->format('d.m.Y H:i') : '' }}</td>
    </tr>
    <tr>
        <th>Обновлено</th>
        <td>{{ $teacher->updated_at ? $teacher->updated_at->format('d.m.Y H:i') : '' }}</td>
    </tr>
</table><br>
<a href="{{route('teachers.index')}}">Назад</a><br>
<a href="{{route('teachers.create')}}">Изменить</a>


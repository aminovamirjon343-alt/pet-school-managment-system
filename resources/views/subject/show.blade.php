<h1>Информация о уроке {{$subject->user_id}}</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <td>{{$subject->id}}</td>
    </tr>
    <tr>
        <th>Имя</th>
        <td>{{$subject->name}}</td>
    </tr>
    <tr>
        <th>Описания</th>
        <td>{{$subject->description}}</td>
    </tr>
    <tr>

    <tr>
        <th>Создано</th>
        <td>{{ $subject->created_at ? $subject->created_at->format('d.m.Y H:i') : '' }}</td>
    </tr>
    <tr>
        <th>Обновлено</th>
        <td>{{ $subject->updated_at ? $subject->updated_at->format('d.m.Y H:i') : '' }}</td>
    </tr>
</table><br>
<a href="{{route('subjects.index')}}">Назад</a><br>
<a href="{{route('subjects.create')}}">Изменять</a>

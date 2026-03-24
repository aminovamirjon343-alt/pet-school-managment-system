<h1>Информация об этом классе: {{$class->name}}</h1>

<table border="1">
    <tr>
        <th>Школа</th>
        <td>{{$class->school_id}}</td>
    </tr>
    <tr>
        <th>Name</th>
        <td>{{$class->name}}</td>
    </tr>
    <tr>
        <th>Учитель</th>
        <td>{{$class->teacher_id}}</td>
    </tr>
    <tr>
        <th>Год</th>
        <td>{{$class->year}}</td>
    </tr>
    <tr>
        <td>{{ $class->created_at ? $class->created_at->format('d.m.Y H:i') : '' }}</td>
        <td>{{ $class->updated_at ? $class->updated_at->format('d.m.Y H:i') : '' }}</td>
    </tr>
</table><br>
<a href="{{route('classes.index')}}">Назад</a><br>
<a href="{{route('classes.create')}}">Изменить</a>

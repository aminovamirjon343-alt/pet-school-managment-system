<h3>Информация о урок {{$lesson->subject_id}}</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <td>{{$lesson->id}}</td>
    </tr>
    <tr>
        <th>subject_id</th>
        <td>{{$lesson->subject_id}}</td>
    </tr>
    <tr>
        <th>teacher_id</th>
        <td>{{$lesson->teacher_id}}</td>
    </tr>
    <tr>
        <th>day_of_week</th>
        <td>{{$lesson->day_of_week}}</td>
    </tr>
    <tr>
        <th>start_time</th>
        <td>{{$lesson->start_time}}</td>
    </tr>
    <tr>
        <th>end_time</th>
        <td>{{$lesson->end_time}}</td>
    </tr>
</table><br>

<a href="{{route('lessons.index')}}">Назад</a><br>
<a href="{{route('lessons.create')}}">Изменить</a>

<a href="{{route('classes.create')}}">+Добавить</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>school_id</th>
        <th>name</th>
        <th>teacher_id</th>
        <th>year</th>
        <th>Действия</th>
    </tr>
    @foreach($classes as $class)
        <tr>
            <td>{{$class->id}}</td>
            <td>{{$class->school_id}}</td>
            <td>{{$class->name}}</td>
            <td>{{$class->teacher_id}}</td>
            <td>{{$class->year}}</td>
            <td>
                <a href="{{route('classes.edit')}}">Редактировать</a>
                <form action="{{route('classes.destroy',$classes)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Save</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

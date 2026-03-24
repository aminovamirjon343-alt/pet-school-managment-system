<h1>Информация о {{$user->name}}</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <td>{{$user->id}}</td>
    </tr>
    <tr>
        <th>Name</th>
        <td>{{$user->name}}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{$user->email}}</td>
    </tr>
    <tr>
        <th>Password</th>
        <td>{{$user->password}}</td>
    </tr>
    <tr>
        <th>Role</th>
        <td>{{$user->role}}</td>
    </tr>
    <tr>
        <th>Tel</th>
        <td>{{$user->phone}}</td>
    </tr>
    <tr>
        <th>Time</th>
        <td>{{ $user->created_at ? $user->created_at->format('d.m.Y H:i') : '' }}</td>
    </tr>
    <tr>
        <th>Обнавить</th>
        <td>{{ $user->updated_at ? $user->updated_at->format('d.m.Y H:i') : '' }}</td>

    </tr>
</table><br>

<a href="{{route('users.index')}}">Назад</a><br>
<a href="{{route('users.create')}}">Изменить</a>


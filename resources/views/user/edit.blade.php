<form action="{{route('users.update',$users->id)}}" method="post">
    @csrf
    @method('PUT')
    <label>Названия</label>
    <input type="text" name="name"><br>
    <label>Email</label>
    <input type="text" name="email"><br>
    <label>Password</label>
    <input type="text" name="password"><br>
    <label>Role</label>
    <select name="role">
        <option value="admin">Admin</option>
        <option value="teacher">Teacher</option>
        <option value="student">Student</option>
        <option value="parent">Parent</option>
    </select><br>
    <input type="text" name="Role"><br>
    <label>Phone</label>
    <input type="number" name="phone"><br>
    <button type="submit">Save</button>
</form>

<form action="{{ route('users.store') }}" method="POST">
    @csrf

    <label>Name</label>
    <input type="text" name="name"><br>

    <label>Email</label>
    <input type="text" name="email"><br>

    <label>Password</label>
    <input type="password" name="password"><br>

    <label>Role</label>
    <select name="role">
        <option value="admin">Admin</option>
        <option value="teacher">Teacher</option>
        <option value="student">Student</option>
        <option value="parent">Parent</option>
    </select><br>

    <label>Phone</label>
    <input type="text" name="phone"><br>

    <button type="submit">Save</button>
</form>

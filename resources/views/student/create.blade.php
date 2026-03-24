<form action="{{ route('students.store') }}" method="post">
    @csrf

    <label>User ID</label>
    <select name="user_id" required>
        <option value="">User</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{$user->name }}</option>
        @endforeach
    </select><br>

    <label>Школа</label>
    <select name="school_id" required>
        <option value="">Выберите школу</option>
        @foreach($schools as $school)
            <option value="{{ $school->id }}">{{ $school->name }}</option>
        @endforeach
    </select><br>

    <label>Class ID</label>
    <select name="class_id" required>
        <option value="">Class</option>
        @foreach($classes as $class)
            <option value="{{ $class->id }}">{{ $class->name }}</option>
        @endforeach
    </select><br>

    <label>First Name</label>
    <input type="text" name="first_name" ><br>

    <label>Last Name</label>
    <input type="text" name="last_name" ><br>

    <label>Birth Date</label>
    <input type="date" name="birth_date" ><br>

    <label>Gender</label>
    <input type="text" name="gender"><br>

    <label>Address</label>
    <input type="text" name="address"><br>

    <label>Phone</label>
    <input type="number" name="phone"><br>

    <button type="submit">Save</button>
</form>

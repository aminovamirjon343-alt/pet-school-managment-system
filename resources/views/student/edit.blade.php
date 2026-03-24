<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>User ID</label>
    <select name="user_id" required>
        <option value="">User</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{$user->name }}</option>
        @endforeach
    </select><br>

    <label>Школа</label>
    <select name="school_id" required>
        @foreach($schools as $school)
            <option value="{{ $school->id }}" @if($student->school_id == $school->id) selected @endif>
                {{ $school->name }}
            </option>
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
    <input type="text" name="first_name" value="{{ $student->first_name }}" required><br>

    <label>Last Name</label>
    <input type="text" name="last_name" value="{{ $student->last_name }}" required><br>

    <label>Birth Date</label>
    <input type="date" name="birth_date" value="{{ $student->birth_date }}" required><br>

    <label>Gender</label>
    <input type="text" name="gender" value="{{ $student->gender }}" required><br>

    <label>Address</label>
    <input type="text" name="address" value="{{ $student->address }}" required><br>

    <label>Phone</label>
    <input type="number" name="phone" value="{{ $student->phone }}" required><br>

    <button type="submit">Update</button>
</form>

<form action="{{ route('teachers.update', $teacher->id) }}" method="post">
    @csrf
    @method('PUT')

    <label>User ID</label>
    <input type="text" name="user_id" value="{{ $teacher->user_id }}"><br>

    <label>School ID</label>
    <input type="text" name="school_id" value="{{ $teacher->school_id }}"><br>

    <label>First Name</label>
    <input type="text" name="first_name" value="{{ $teacher->first_name }}"><br>

    <label>Last Name</label>
    <input type="text" name="last_name" value="{{ $teacher->last_name }}"><br>

    <label>Subject</label>
    <label>Уроки</label>
    <select name="subject_id" required>
        <option value="">Выберите учобу</option>
        @foreach($subjects as $subject)
            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
        @endforeach
    </select><br>

    <label>Phone</label>
    <input type="text" name="phone" value="{{ $teacher->phone }}"><br>

    <label>Experience</label>
    <input type="text" name="experience" value="{{ $teacher->experience }}"><br>

    <button type="submit">Save</button>
</form>

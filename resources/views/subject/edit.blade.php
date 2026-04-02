<form action="{{ route('subjects.update', $subject->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label> Name</label>
    <input type="text" name="name" value="{{ $subject->first_name }}" required><br>

    <label>Описания</label>
    <input type="text" name="description" value="{{ $subject->description }}" required><br>

    <button type="submit">Update</button>
</form>

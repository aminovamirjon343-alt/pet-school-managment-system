<form action="{{ route('subjects.store') }}" method="post">
    @csrf

    <label>Name</label>
    <input type="text" name="name"><br>

    <label>description</label>
    <input type="text" name="description"><br>

    <button type="submit">Save</button>
</form>

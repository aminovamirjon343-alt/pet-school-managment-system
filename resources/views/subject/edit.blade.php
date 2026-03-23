<form action="{{route('subjects.update',$subject->id)}}" method="post">
@csrf
@method('PUT')
    <label>Name</label>
    <input type="text" name="name"><br>
    <label>description</label>
    <input type="text" name="description"><br>
    <button type="submit">Save</button>
</form>

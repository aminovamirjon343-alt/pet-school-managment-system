<form action="{{route('schools.update',$school->id)}}" method="post">
 @csrf
@method('PUT')
    <label>Названия</label>
    <input type="text" name="name"><br>
    <label>Ригион</label>
    <input type="text" name="region"><br>
    <label>City</label>
    <input type="text" name="city"><br>
    <label>Address</label>
    <input type="text" name="address"><br>
    <label>Director_Name</label>
    <input type="text" name="director_name"><br>
    <label>Phone</label>
    <input type="number" name="phone"><br>
    <button type="submit">Save</button><br>
</form>

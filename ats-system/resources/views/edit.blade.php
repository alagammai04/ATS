<h2>Edit Student</h2>
<form action="{{route('students.update',$student->id)}}">
    @csrf @method('PUT')
    <label for="name">Name</label>
    <input type="text" >{{$s->name}} <br>
      <label for="qualification">$s->qualification/label>
    <input type="text">{{$s->qualification}} <br>
</form>

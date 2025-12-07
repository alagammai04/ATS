<h1>Add student</h1>
<form method="POST" action={{route('students.store')}}>
    @csrf
    <label for="name">Namae</label>
    <input type="text"><br>
    <label for="qualification">Qualification</label>
    <input type="text"><br>
    <button type="submit">save</button>
</form>
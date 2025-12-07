<h1>Add student</h1>
<form method="POST" action={{route('students.store') }}>
    @csrf
    <label for="name">Namae</label>
    <input type="text" name="name" id="name" required><br>
    <label for="qualification">Qualification</label>
    <input type="text" name="qualification" id="qualification" required><br>
    <button type="submit">save</button>
</form>
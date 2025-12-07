<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<a href="{{route('students.create') }}">Add student</a>
    <table>
        <tr>
            <td>Name</td>
            <td>Qualification</td>
            <td>Action</td>
        </tr>
        @foreach($students as $s)
        <tr>
            <td>{{$s->name}}</td>
            <td>{{$s->qualification}}</td>
            <td>
                <a href="{{route('students.edit', $s->id) }}">Edit</a>
                <form action="{{route('students.destroy', $s->$id) }}" method="POST">
                    @csrf @method('delete')
<button type="submit">Delete</button>
                </form>
            </td>

        </tr>
        @endforeach
    </table>
</body>
</html>
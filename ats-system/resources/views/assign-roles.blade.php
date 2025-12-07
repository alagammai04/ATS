<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Roles</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #1a1a2e;
            color: #e4e4e7;
        }
    </style>
</head>
<body class="p-8 flex justify-center items-center min-h-screen">
    <div class="bg-gray-800 rounded-lg shadow-xl p-8 max-w-lg w-full">
        <h1 class="text-2xl font-bold text-center mb-6 text-purple-400">Assign Role to {{ $user->name }}</h1>

        @if(session('success'))
            <div class="bg-green-600 text-white p-4 rounded-md mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('users.assign-roles.store', $user->id) }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="role_id" class="block text-gray-300 font-semibold mb-2">Select Role:</label>
                <select name="role_id" id="role_id" class="w-full p-2.5 rounded-md bg-gray-700 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" @if($userRole && $userRole->id == $role->id) selected @endif>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="text-center">
                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2.5 px-6 rounded-full transition-colors duration-200">
                    Assign Role
                </button>
            </div>
        </form>
    </div>
</body>
</html>

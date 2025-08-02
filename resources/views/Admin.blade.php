<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin-{{ $name }}</title>
</head>
@vite('resources/css/app.css')
<body>
<x-navbar :name="$name"></x-navbar>


    <div class="flex flex-col items-center justify-center p-10">
        
        @if ($users->isNotEmpty())
            
        <div class="bg-white shadow-md rounded-xl w-full max-w-3xl p-6">
            <h2 class="text-2xl font-semibold text-green-900 mb-4 text-center">Users</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">name</th>
                            <th class="px-4 py-2 text-left">email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $user->id }}</td>
                                <td class="px-4 py-2">{{ $user->name }}</td>
                                <td class="px-4 py-2 w-70">{{ $user->email }}</td>
                                
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $users->links() }}
        @else
        <h1 class="text-xl text-red-500">No user found</h1>
 @endif
    </div>
  

</body>
</html>
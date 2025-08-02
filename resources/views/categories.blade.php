<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Categories</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <x-navbar :name="$name"></x-navbar>

    @session('category')
        <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-md max-w-md mx-auto my-4 text-center font-medium">
            {{ session('category') }}
        </div>
    @endsession

    <div class="flex flex-col items-center justify-center min-h-screen p-2 space-y-10">
        
        <!-- Add Category Card -->
        <div class="bg-white shadow-lg rounded-xl w-full max-w-md p-8">
            <h2 class="text-2xl font-semibold text-center mb-6">Add Category</h2>
            <form action="/add-category" method="POST" class="space-y-4">
                @csrf
                <input 
                    name="category" 
                    type="text" 
                    placeholder="Enter category name"
                    class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none"
                >
                 @error('category')
             <div class="text-red-500">{{ $message }}</div>   
            @enderror
                <button 
                    type="submit" 
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-md transition duration-300"
                >
                    Add Category
                </button>
            </form>
        </div>

        <!-- Category List -->
        @if ($categories->isNotEmpty())
            
        <div class="bg-white shadow-md rounded-xl w-full max-w-3xl p-6">
            <h2 class="text-2xl font-semibold text-blue-600 mb-4 text-center">Categories List</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Creator</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $category->id }}</td>
                                <td class="px-4 py-2">{{ $category->name }}</td>
                                <td class="px-4 py-2">{{ $category->creator }}</td>
                                <td class="px-4 py-2 cursor-pointer flex">
                                    <a href="category/delete/{{ $category->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg>
                                    </a>
                                   <a href="quiz-list/{{ $category->id }}/{{ $category->name }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/></svg>                                    </a>
                                    </a>
                                    </td>
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
 @endif
    </div>

</body>
</html>

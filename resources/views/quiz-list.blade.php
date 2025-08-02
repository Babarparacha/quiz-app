<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quiz List</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <x-navbar :name="$name"></x-navbar>

    <div class="flex flex-col items-center justify-center p-10">
        
        @if ($quizData->isNotEmpty())
            
        <div class="bg-white shadow-md rounded-xl w-full max-w-3xl p-6">
            <h2 class="text-2xl font-semibold text-blue-600 mb-4 text-center">Category-{{ $category }}
                <a href="/admin-categories" class="text-sm cursor-pointer text-yellow-500">back</a>
            </h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Category</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quizData as $data)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $data->id }}</td>
                                <td class="px-4 py-2 w-100">{{ $data->name }}</td>
                                <td class="px-4 py-2 cursor-pointer">
                                    <a href="/show-quiz/{{ $data->id }}/{{ $data->name }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/></svg>                                    </a>
                                    </a>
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

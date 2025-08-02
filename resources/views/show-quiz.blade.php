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

    <div class="flex flex-col items-center justify-center p-10">
        
        @if ($mcqs->isNotEmpty())
            
        <div class="bg-white shadow-md rounded-xl w-full max-w-3xl p-6">
            <h2 class="text-2xl font-semibold text-blue-600 mb-4 text-center"> Quiz-{{ $quizName }}
                <a href="/add-quiz" class="text-sm cursor-pointer text-yellow-500">back</a>
            </h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Question</th>
                            {{-- <th class="px-4 py-2 text-left">Creator</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mcqs as $mcq)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $mcq->id }}</td>
                                <td class="px-4 py-2 w-170">{{ $mcq->question }}</td>
                                {{-- <td class="px-4 py-2">{{ $category->creator }}</td>
                                <td class="px-4 py-2 cursor-pointer">
                                    <a href="category/delete/{{ $category->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></td>
                                    </a>
                                </tr> --}}
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
 @endif
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> Categories</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <x-user-navbar></x-user-navbar>

    <div class="flex flex-col items-center justify-center p-10">
        
        @if ($quizData->isNotEmpty())
            
        <div class="bg-white shadow-md rounded-xl w-full max-w-3xl p-6">
            <h2 class="text-2xl font-semibold text-green-900 mb-4 text-center">Category-{{str_replace('-',' ',$category)  }}
                <a href="/" class="text-sm cursor-pointer text-yellow-500">back</a>
            </h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">MCQs</th>
                            <th class="px-4 py-2 text-left">Category</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quizData as $data)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $data->id }}</td>
                                <td class="px-4 py-2">{{ $data->mcqs_count }}</td>
                                <td class="px-4 py-2 w-70">{{ $data->name }}</td>
                                <td class="px-4 py-2 cursor-pointer">
                                    <a class="text-green-900 font-bold text-lg" href="/start-quiz/{{ $data->id }}/{{str_replace(' ','-',$data->name)   }}">Attempt Quiz</a>
                                </tr> 
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <h1 class="text-xl text-red-500">No quiz Found</h1>
 @endif
    </div>
        <x-footer-user></x-footer-user>

</body>
</html>

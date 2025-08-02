<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>quiz-system</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <x-user-navbar></x-user-navbar>
    <div class="flex flex-col bg-gray-100 items-center min-h-screen">
        @if (session('message-success'))
            <div>
                <p class="text-green-500 font-bold"><span>@if (session('user'))
                    {{ session('user')->name }}
                @endif</span>{{ session('message-success') }}</p>
            </div>
        @endif
  <h1 class="text-4xl font-bold text-green-900 p-5">Check Your Skills</h1>
  <div class="w-full max-w-md">
    <form action="/search-quiz" method="GET">
    <div class="relative">
        <input name="search" class="w-full px-4 py-2 border border-gray-500 rounded-2xl shadow" type="text" placeholder="Search Quiz">
    <button class="absolute right-3 top-3">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/></svg>     
    </button>
    </div>
    </form>
  </div>
   <!-- Category List -->
        @if ($categories->isNotEmpty())
            
        <div class="bg-white shadow-md rounded-xl w-full max-w-3xl p-6">
            <h2 class="text-2xl font-semibold text-green-900 mb-4 text-center">Categories List</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="px-4 py-2 text-left">S.No</th>
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Total Quiz</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $key=>$category)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $key+1}}</td>
                                <td class="px-4 py-2">{{ $category->name }}</td>
                                <td class="px-4 py-2">{{ $category->quiz_count }}</td>
                                 <td class="px-4 py-2 cursor-pointer flex">
                                   <a href="user-quiz-list/{{ $category->id }}/{{str_replace(' ','-',$category->name)}}">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/></svg>                                    </a>
                                    </a>
                                    </td>
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <h1 class="text-xl text-red-500">No Category yet </h1>
     @endif
     <h2 class="text-2xl font-semibold text-green-900 mb-4 text-center my-3">Top Quiz</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="px-4 py-2 text-left">Category</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quizData as $data)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2 w-150">{{ $data->name }}</td>
                                <td class="px-4 py-2 cursor-pointer w-150">
                                    <a class="text-green-900 font-bold text-lg" href="/start-quiz/{{ $data->id }}/{{str_replace(' ','-',$data->name)  }}">Attempt Quiz</a>
                                </tr> 
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
            
 
    </div>
<x-footer-user></x-footer-user>
</body>
</html>

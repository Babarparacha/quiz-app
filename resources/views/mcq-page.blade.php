<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>quiz page </title>
</head>
@vite('resources/css/app.css')
<body>
    <x-user-navbar></x-user-navbar>
        <div class="flex flex-col items-center justify-center p-10">
            <h1 class="text-2xl font-semibold text-green-900 mb-4 text-center">{{ $quizName }}</h1>
            <h2 class="text-2xl font-semibold text-green-900 mb-4 text-center">Questions {{ session('currentQuiz')['currentMcqs'] }} of {{ session('currentQuiz')['totalMcqs'] }}</h2>
         <div class="mt-2 p-4 bg-white shadow-2xl rounded-xl w-140  ">
            <h3 class="text-green-900 font-bold text-lg mb-3">{{ $mcqData->question }}</h3>
            <form  class="space-y-4" action="/submit-next/{{ $mcqData->id  }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $mcqData->id }}">
                <label for="option_1" class="border p-3 shadow-lg flex rounded-xl cursor-pointer hover:bg-green-100">
                <input value="a" name="option" id="option_1" class="text-blue-500" type="radio" value="option_1"><span class="text-green-900 pl-2 ">{{ $mcqData->a }}</span>
                </label>
                <label for="option_2" class="border p-3 shadow-lg flex rounded-xl cursor-pointer hover:bg-green-100">
                <input value="b" name="option" id="option_2" class="text-blue-500" type="radio" value="option_1"><span class="text-green-900 pl-2 ">{{ $mcqData->b }}</span>
                </label>
                <label for="option_3" class="border p-3 shadow-lg flex rounded-xl cursor-pointer hover:bg-green-100">
                <input value="c" name="option" id="option_3" class="text-blue-500" type="radio" value="option_1"><span class="text-green-900 pl-2 ">{{ $mcqData->c }}</span>
                </label>
                <label for="option_4" class="border p-3 shadow-lg flex rounded-xl cursor-pointer hover:bg-green-100">
                <input value="d" name="option" id="option_4" class="text-blue-500" type="radio" value="option_1"><span class="text-green-900 pl-2 ">{{ $mcqData->d }}</span>
                </label>
               
            <button class=" w-full bg-blue-500 rounded-lg p-2 text-white hover:bg-blue-300" type="submit">Submit Answer And Next</button>

            </form>
         </div>
        </div>
                <x-footer-user></x-footer-user>
</body>
</html>
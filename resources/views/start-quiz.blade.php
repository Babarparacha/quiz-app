<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>start quiz </title>
</head>
@vite('resources/css/app.css')
<body>
    <x-user-navbar></x-user-navbar>
        <div class="flex flex-col items-center justify-center p-10">
             @if (session('message-success'))
            <div>
                <p class="text-green-500 font-bold">{{ session('message-success') }}</p>
            </div>
        @endif
            <h1 class="text-2xl font-semibold text-green-900 mb-4 text-center">Category-{{str_replace('-',' ',$name)}}</h1>
            <h2 class="text-lg font-semibold text-green-900 mb-4 text-center">This quiz Contain {{ $quizCount }} question and no limit to Attempt this Quiz </h2>
            <h3 class="text-2xl font-semibold text-green-900 mb-4 text-center">Good Luck </h3>
            @if (session('user'))
            <a href="/mcq-page/{{ session('firstMCQ')->id}}/{{ str_replace(' ','-',$name) }}" class=" bg-blue-500 rounded-md p-2 text-white" type="submit"> Start Quiz</a>
            @else
            <a href="/user-signup-quiz" class=" bg-blue-500 rounded-md p-2 text-white" type="submit">Login/SignUp to Start Quiz</a>
            <a href="/user-sigin-quiz" class=" bg-blue-500 rounded-md p-2 text-white my-3" type="submit">Login to Start Quiz</a>
            @endif

        </div>
                <x-footer-user></x-footer-user>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quiz Result</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <x-user-navbar></x-user-navbar>

    <div class="flex flex-col bg-gray-100 items-center min-h-screen">
        <h1 class="text-4xl font-bold text-green-900 p-5">Quiz Result</h1>
        @if (($correctAns * 100 / count($resultData)) >= 70)

        <a class="font-bold text-green-500" href="/certificate">view and download certificate</a>
        @endif
        @if ($resultData->isNotEmpty())
            <div class="bg-white shadow-md rounded-xl w-full max-w-3xl p-6">
                <h3 class="text-2xl font-semibold text-green-900 mb-4 text-center">{{ $correctAns }} out of {{ count($resultData) }} correct</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-200 text-gray-700">
                                <th class="px-4 py-2 text-left">S.No</th>
                                <th class="px-4 py-2 text-left">Question</th>
                                <th class="px-4 py-2 text-left">Result</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resultData as $key => $data)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $key + 1 }}</td>
                                    <td class="px-4 py-2">{{ $data->question }}</td>
                                    <td class="px-4 py-2">
                                        <span class="{{ $data->is_correct == '1' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold' }}">
                                            {{ $data->is_correct == '1' ? 'Correct' : 'Wrong' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <h1 class="text-xl text-red-500">No quiz yet</h1>
        @endif
    </div>

    <x-footer-user></x-footer-user>
</body>
</html>

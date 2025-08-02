<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>user detail page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <x-user-navbar></x-user-navbar>
    <div class="flex flex-col bg-gray-100 items-center min-h-screen">
  <h1 class="text-4xl font-bold text-green-900 p-5">Attempted Quix</h1>

   <!-- Category List -->
        @if ($records->isNotEmpty())
            
        <div class="bg-white shadow-md rounded-xl w-full max-w-3xl p-6">
            {{-- <h2 class="text-2xl font-semibold text-green-900 mb-4 text-center">Categories List</h2> --}}
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="px-4 py-2 text-left">S.No</th>
                            <th class="px-4 py-2 text-left w-100">Name</th>
                            <th class="px-4 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($records as $key=>$record)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $key+1}}</td>
                                <td class="px-4 py-2">{{ $record->name }}</td>
                              <td class="px-4 py-2">
                                @if ($record->status == 2)
                                    <span class="text-green-500">Completed</span>
                                @else
                                    <span class="text-orange-500">Pending</span>
                                @endif
                            </td>

                                
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
            
        @else
            <h1 class="text-xl text-red-500">No Category yet </h1>
 @endif
    </div>
<x-footer-user></x-footer-user>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quiz</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div>
        <x-navbar :name="$name" />

        <div class="flex flex-col items-center justify-center py-3 p-2">
            <!-- Add Quiz Card -->
            <div class="bg-white shadow-lg rounded-xl w-full max-w-md p-8">
                
                @if (!session('quizDetail'))
                <h2 class="text-2xl font-semibold text-center mb-6">Add Quiz</h2>
                    <form action="/add-quiz" method="GET" class="space-y-4">
                        {{-- @csrf --}}
                        <input 
                            name="quiz" required
                            type="text" 
                            placeholder="Enter quiz name"
                            class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        >

                        <select 
                            name="category_id" 
                            class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        >
                            <option value="" disabled selected>Select a category</option>
                            @foreach ($categories as $cate)
                                <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                            @endforeach
                        </select>

                        <button
                            type="submit"
                            class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-md transition duration-300"
                        >
                            Add Quiz
                        </button>
                    </form>
                @else
                <p class="text-green-500 font-bold">Quiz: {{ session('quizDetail')->name }}</p>
               <a href="" class="text-green-500 font-bold">Total <span class="text-yellow">{{ $totalMcqs }}</span></a>
               @if ($totalMcqs>0)
                   <span class="text-yellow-500"><a href="/show-quiz/{{ session('quizDetail')->id }}/{{ session('quizDetail')->name }}">Show All</a></span>
               @endif
                <h2 class="text-2xl font-semibold text-center mb-6">Add Mcq</h2>
                 <form action="/add-mcq" method="POST" class="space-y-4">
                        @csrf
                        <textarea  name="question" type="text" placeholder="Enter question"
                            class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        ></textarea>
                         @error('question')
                        <div class="text-red-500">{{ $message }}</div>   
                        @enderror
                    <input  name="a" type="text"  placeholder="Enter first option" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none">
                     @error('a')
                        <div class="text-red-500">{{ $message }}</div>   
                        @enderror
                    <input  name="b" type="text"  placeholder="Enter second option" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none">
                   @error('b')
                        <div class="text-red-500">{{ $message }}</div>   
                        @enderror
                        <input  name="c" type="text"  placeholder="Enter third option" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none">
                         @error('c')
                        <div class="text-red-500">{{ $message }}</div>   
                        @enderror
                        <input  name="d" type="text"  placeholder="Enter fourth option" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none">
                       @error('d')
                        <div class="text-red-500">{{ $message }}</div>   
                        @enderror    
                    <select 
                            name="right_ans" 
                            class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        >
                            <option value="" disabled selected>Select Right Answer</option>
                            
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                        
                        </select>
                        @error('right_ans')
                        <div class="text-red-500">{{ $message }}</div>   
                        @enderror  
                        <button name="submit" value="add_more" type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-md transition duration-300"> Add More </button>
                        <button name="submit" value="done" type="submit" class="w-full bg-green-500 hover:bg-green-300 text-white py-2 rounded-md transition duration-300"> Add And Finsh </button>
                       <a class="w-full block text-center bg-red-500 hover:bg-red-300 text-white py-2 rounded-md transition duration-300" href="/end-quiz">Finish and Move</a>

                    </form>
                @endif
            </div>
        </div>
    </div>
</body>
</html>

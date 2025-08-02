<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>sign up </title>
</head>
@vite('resources/css/app.css')
<body>
    <x-user-navbar></x-user-navbar>
    <div class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl p-8 shadow-lg w-full max-w-sm">
        <h1 class="text-2xl text-center text-gray-800 mb-6">SignUp Page</h1>
        {{-- @error('user')
             <div class="text-red-500">{{ $message }}</div>   
            @enderror --}}
        <form action="/user-signup" method="POST" class="space-y-4">
            @csrf 
            <div>    
                <label for=""  >UserName</label>
                <input name="name" class="focus:outline-none w-full px-4 border border-gray-300 rounded-xl p-2" type="text" placeholder="name">
            </div>
            @error('name')
             <div class="text-red-500">{{ $message }}</div>   
            @enderror
            <div>    
                <label for=""  >Email</label>
                <input name="email" class="focus:outline-none w-full px-4 border border-gray-300 rounded-xl p-2" type="email" placeholder="Email">
            </div>
            @error('email')
             <div class="text-red-500">{{ $message }}</div>   
            @enderror
            <div>    
                <label for="" class="text-gray-600 mb-1">Password</label>
                <input name="password" class="focus:outline-none w-full px-4 border border-gray-300 rounded-xl p-2" type="password" placeholder="passsword">
            </div>
             @error('password')
             <div class="text-red-500">{{ $message }}</div>   
            @enderror
            <div>    
                <label for="" class="text-gray-600 mb-1">Confirm Password</label>
                <input name="password_confirmation" class="focus:outline-none w-full px-4 border border-gray-300 rounded-xl p-2" type="password" placeholder="confirm passsword">
            </div>
        
            <button class="w-full bg-blue-500 rounded-lg p-2 text-white" type="submit">Sign Up</button>
        </form>
    </div>
    </div>
        <x-footer-user></x-footer-user>
</body>
</html>
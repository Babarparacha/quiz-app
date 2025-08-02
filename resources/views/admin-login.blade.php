<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>admin-login</title>
</head>
@vite('resources/css/app.css')
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl p-8 shadow-lg w-full max-w-sm">
        <h1 class="text-2xl text-center text-gray-800 mb-6">Admin Login Page</h1>
        @error('user')
             <div class="text-red-500">{{ $message }}</div>   
            @enderror
        <form action="/admin-login" method="POST" class="space-y-4">
            @csrf 
            <div>    
                <label for=""  >Name</label>
                <input name="name" class="focus:outline-none w-full px-4 border border-gray-300 rounded-xl p-2" type="text" placeholder="name">
            </div>
            @error('name')
             <div class="text-red-500">{{ $message }}</div>   
            @enderror
            <div>    
                <label for="" class="text-gray-600 mb-1">Password</label>
                <input name="password" class="focus:outline-none w-full px-4 border border-gray-300 rounded-xl p-2" type="password" placeholder="passsword">
            </div>
             @error('password')
             <div class="text-red-500">{{ $message }}</div>   
            @enderror
            <button class="w-full bg-blue-500 rounded-lg p-2 text-white" type="submit">Login</button>
        </form>
    </div>
</body>
</html>
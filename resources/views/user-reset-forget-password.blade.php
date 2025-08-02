<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>user-update password</title>
</head>
@vite('resources/css/app.css')
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl p-8 shadow-lg w-full max-w-sm">
        <h1 class="text-2xl text-center text-gray-800 mb-6"> Reset Your Password</h1>
      
        <form action="/user-set-forget-password" method="POST" class="space-y-4">
            @csrf
            <div>    
                <input value="{{ $email }}" name="email" class="focus:outline-none w-full px-4 border border-gray-300 rounded-xl p-2" type="hidden" placeholder="Email">
            </div>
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
        
            <button class="w-full bg-blue-500 rounded-lg p-2 text-white" type="submit">Update Password</button>
        
        </form>
    </div>
</body>
</html>
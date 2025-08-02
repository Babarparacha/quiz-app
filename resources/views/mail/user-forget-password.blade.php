<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Password Reset - Quiz-System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans">
  <div class="max-w-xl mx-auto bg-white p-6 mt-10 border border-gray-300 rounded-md shadow-md">
    <h2 class="text-2xl font-bold text-blue-600 mb-4 text-center">Quiz-System</h2>
    <h3 class="text-xl font-semibold text-gray-800 mb-2">Reset Your Password</h3>
    <p class="text-gray-700 mb-4">
      Hello, <br><br>
      We received a request to reset your password for your Quiz-System account.
      Click the button below to set a new password.
    </p>
    
    <div class="text-center my-6">
      <a href="{{ $link }}"
         class="bg-blue-600 text-white px-6 py-2 rounded-md text-lg font-medium hover:bg-blue-700 transition">
        Reset Password
      </a>
    </div>

    <p class="text-sm text-gray-600 mt-6">
      If you didn’t request a password reset, you can safely ignore this email. 
      This password reset link will expire in 60 minutes.
    </p>

    <hr class="my-6 border-t border-gray-200">

    <p class="text-xs text-gray-500 text-center">
      &copy; 2025 Quiz-System. All rights reserved.
    </p>
  </div>
</body>
</html>

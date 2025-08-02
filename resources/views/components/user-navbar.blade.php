<nav class="bg-white shadow-md px-4 py-3">
      <div class=" flex justify-between items-center">
        <div class="text-2xl text-gray-700 cursor-pointer">Quiz-System</div>
        <div class="space-x-4">
            <a class="text-gray-700 hover:text-blue-500" href="/">Home</a>
            <a class="text-gray-700 hover:text-blue-500" href="/categories">Categories</a>
            @if (session('user'))
            <a class="text-gray-700 hover:text-blue-500" href="/user-detail">Welcome {{ session('user')->name }}</a>
            <a class="text-gray-700 hover:text-blue-500" href="/user-logout">Logout</a>
            @else
            <a class="text-gray-700 hover:text-blue-500" href="/user-login">Login</a>
            <a class="text-gray-700 hover:text-blue-500" href="/user-signup">SignUp</a>
            <a class="text-gray-700 hover:text-blue-500" href="">Blog</a>
            @endif
        </div>
    </div>
    </nav>
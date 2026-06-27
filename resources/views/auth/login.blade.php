<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Status Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="m-0 p-0 flex h-screen overflow-hidden bg-gray-100">

    <!-- Left Side: Login Form -->
    <div class="flex flex-col justify-center items-center bg-white w-full md:w-1/2 p-8 md:p-24">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

            @if(session('error'))
                <div class="text-red-500 mb-4 text-center">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                    <input type="email" name="email" id="email" class="w-full border border-gray-300 rounded px-4 py-2" required autofocus>
                </div>
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                    <input type="password" name="password" id="password" class="w-full border border-gray-300 rounded px-4 py-2" required>
                </div>

                <div class="flex justify-between items-center">
                    {{-- <a href="{{ route('password.request') }}" class="text-blue-500 hover:underline text-sm">Forgot your password?</a> --}}
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                    Login
                </button>
            </form>
        </div>
    </div>

    <!-- Right Side-->
    <div class="hidden md:block md:w-3/4 ">
        <img src="{{ asset('images/ani.gif') }}" alt="Login GIF" class="w-full h-full">
    </div>

</body>
</html>

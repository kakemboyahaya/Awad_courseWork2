<!DOCTYPE html>
<html>
<head>
    <title>Doctor Password & Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-md rounded-lg p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold mb-4 text-center text-blue-600">Doctor Login / Set Password</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('doctor.handleAuth') }}" method="POST">
            @csrf
            <label class="block mb-2 font-semibold">Name</label>
            <input type="text" name="name" class="w-full p-2 border rounded mb-3" required>

            <label class="block mb-2 font-semibold">Email</label>
            <input type="email" name="email" class="w-full p-2 border rounded mb-3" required>

            <label class="block mb-2 font-semibold">Password</label>
            <input type="password" name="password" class="w-full p-2 border rounded mb-5" required>

            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">Continue</button>
        </form>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-50 to-gray-100 overflow-hidden h-screen">

<section class="h-screen flex items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-8">

        <h2 class="text-3xl font-bold text-center mb-2 text-gray-800">
            Create Account
        </h2>
        <p class="text-center text-gray-500 mb-6">
            Daftar untuk mulai menggunakan perpustakaan
        </p>

        <!-- ERROR VALIDATION -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-600 px-4 py-2 rounded mb-4 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM REGISTER -->
        <form method="POST" action="{{ route('register.process') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Nama Lengkap
                </label>
                <input
                    type="text"
                    name="name"
                    required
                    class="w-full border px-4 py-2 rounded-lg focus:ring focus:ring-blue-200 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    required
                    class="w-full border px-4 py-2 rounded-lg focus:ring focus:ring-blue-200 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border px-4 py-2 rounded-lg focus:ring focus:ring-blue-200 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Konfirmasi Password
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="w-full border px-4 py-2 rounded-lg focus:ring focus:ring-blue-200 focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Register
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Sudah punya akun?
            <a href="{{ url('/login') }}" class="text-blue-600 font-medium hover:underline">
                Login
            </a>
        </p>

    </div>
</section>

</body>
</html>

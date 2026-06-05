<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login AgriConnect</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-slate-100">

<div class="min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-8">

        <h1 class="text-3xl font-bold text-center mb-6">
            Login AgriConnect
        </h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form
            action="{{ route('login.process') }}"
            method="POST">

            @csrf

            <div class="mb-4">

                <label class="block mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div class="mb-6">

                <label class="block mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <button
                type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-lg">

                Login

            </button>

        </form>

        <div class="text-center mt-6">

            Belum punya akun?

            <a
                href="{{ route('register') }}"
                class="text-green-600 font-semibold">

                Register

            </a>

        </div>

    </div>

</div>

</body>
</html>
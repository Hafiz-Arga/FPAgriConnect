<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Register AgriConnect</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-slate-100">

<div class="min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-lg p-8">

        <h1 class="text-3xl font-bold text-center mb-6">
            Register AgriConnect
        </h1>

        <form
            action="{{ route('register.process') }}"
            method="POST">

            @csrf

            <div class="mb-4">

                <label class="block mb-2">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="nama_lengkap"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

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

            <div class="mb-4">

                <label class="block mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div class="mb-6">

                <label class="block mb-2">
                    Role
                </label>

                <select
                    name="role"
                    class="w-full border rounded-lg p-3"
                    required>

                    <option value="">
                        Pilih Role
                    </option>

                    <option value="Petani">
                        Petani
                    </option>

                    <option value="Pembeli">
                        Pembeli
                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-lg">

                Register

            </button>

        </form>

        <div class="text-center mt-6">

            Sudah punya akun?

            <a
                href="{{ route('login') }}"
                class="text-green-600 font-semibold">

                Login

            </a>

        </div>

    </div>

</div>

</body>
</html>
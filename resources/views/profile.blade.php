<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - AgriConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10">

    <div class="bg-white rounded-lg shadow p-6">

        <div class="flex justify-between items-center mb-6">

            <div>
                <h1 class="text-3xl font-bold text-green-600">
                    Profil Saya
                </h1>

                <p class="text-gray-500">
                    Informasi akun pengguna AgriConnect
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Kembali
            </a>

        </div>

        <hr class="mb-6">

        <div class="space-y-4">

            <div>
                <label class="font-semibold text-gray-600">
                    Nama Lengkap
                </label>

                <p class="text-lg">
                    {{ $user->nama_lengkap }}
                </p>
            </div>

            <div>
                <label class="font-semibold text-gray-600">
                    Email
                </label>

                <p class="text-lg">
                    {{ $user->email }}
                </p>
            </div>

            <div>
                <label class="font-semibold text-gray-600">
                    Role
                </label>

                <p class="text-lg">
                    {{ $user->role }}
                </p>
            </div>

            @if($user->role == 'Petani')
            <div>
                <label class="font-semibold text-gray-600">
                    Status Verifikasi
                </label>

                <p class="text-lg">
                    {{ $user->status_verifikasi }}
                </p>
            </div>
            @endif

            <div>
                <label class="font-semibold text-gray-600">
                    Bergabung Sejak
                </label>

                <p class="text-lg">
                    {{ $user->created_at }}
                </p>
            </div>

        </div>

        <form action="{{ route('logout') }}"
              method="POST"
              class="mt-8">

            @csrf

            <button
                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded">
                Logout
            </button>

        </form>

    </div>

</div>

</body>
</html>
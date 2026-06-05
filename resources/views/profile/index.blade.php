<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - AgriConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

<div class="max-w-4xl mx-auto py-10 px-4">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-green-700">
                Profil Saya
            </h1>

            <p class="text-gray-500">
                Informasi akun pengguna
            </p>
        </div>

        <a href="/dashboard"
           class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
            Kembali
        </a>

    </div>

    <div class="bg-white rounded-2xl shadow p-8">

        <div class="flex items-center gap-4 mb-8">

            <div class="w-16 h-16 rounded-full bg-green-600 text-white flex items-center justify-center text-2xl font-bold">
                {{ strtoupper(substr($user->nama_lengkap,0,1)) }}
            </div>

            <div>
                <h2 class="text-xl font-bold">
                    {{ $user->nama_lengkap }}
                </h2>

                <p class="text-gray-500">
                    {{ $user->role }}
                </p>
            </div>

        </div>

        <div class="space-y-5">

            <div>
                <p class="text-gray-400 text-sm">
                    Email
                </p>

                <p class="font-semibold">
                    {{ $user->email }}
                </p>
            </div>

            <div>
                <p class="text-gray-400 text-sm">
                    Role
                </p>

                <p class="font-semibold">
                    {{ $user->role }}
                </p>
            </div>

            <div>
                <p class="text-gray-400 text-sm">
                    Bergabung Sejak
                </p>

                <p class="font-semibold">
                    {{ $user->created_at->format('d M Y') }}
                </p>
            </div>

        </div>

    </div>

</div>

</body>
</html>
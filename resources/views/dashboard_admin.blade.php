<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-auto py-10">

    <div class="bg-white p-8 rounded shadow">

        <h1 class="text-3xl font-bold text-green-600 mb-4">
            Dashboard Admin
        </h1>

        <p>
            Selamat datang,
            <b>{{ $user->nama_lengkap }}</b>
        </p>

        <p class="mt-2">
            Role:
            <b>{{ $user->role }}</b>
        </p>

    </div>

</div>

</body>
</html>
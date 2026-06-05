<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AgriConnect</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->

    <aside class="w-64 bg-white border-r">

        <div class="p-6 border-b">

            <h1 class="text-2xl font-bold text-green-700">
                AgriConnect
            </h1>

        </div>

        <div class="p-6">

            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-full bg-green-500 text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->nama_lengkap,0,1)) }}
                </div>

                <div>

                    <div class="font-semibold">
                        {{ $user->nama_lengkap }}
                    </div>

                    <div class="text-sm text-gray-500">
                        {{ strtoupper($user->role) }}
                    </div>

                </div>

            </div>

        </div>

        <div class="px-6 text-xs text-gray-400 uppercase font-bold">
            Menu Utama
        </div>

        <nav class="mt-4">

            <a href="/dashboard"
               class="flex items-center px-6 py-3 bg-green-700 text-white">

                <i class="fa-solid fa-chart-line mr-3"></i>

                Dashboard

            </a>

        </nav>

        @if($user->role == 'Pembeli')

        <div class="px-6 mt-8 text-xs text-gray-400 uppercase font-bold">
            Lahan Pre Panen
        </div>

        <nav class="mt-3">

            <a href="#"
               class="block px-6 py-3 hover:bg-gray-100">

                Cari Lahan

            </a>

            <a href="#"
               class="block px-6 py-3 hover:bg-gray-100">

                Status Minat

            </a>

        </nav>

        <div class="px-6 mt-8 text-xs text-gray-400 uppercase font-bold">
            Pasar Mandiri
        </div>

        <nav class="mt-3">

            <a href="#"
               class="block px-6 py-3 hover:bg-gray-100">

                Belanja Produk

            </a>

            <a href="#"
               class="block px-6 py-3 hover:bg-gray-100">

                Keranjang

            </a>

            <a href="#"
               class="block px-6 py-3 hover:bg-gray-100">

                Pesanan Saya

            </a>

        </nav>

        @endif

        @if($user->role == 'Petani')

        <div class="px-6 mt-8 text-xs text-gray-400 uppercase font-bold">
            Menu Petani
        </div>

        <nav class="mt-3">

            <a href="{{ route('produk.index') }}"
               class="block px-6 py-3 hover:bg-gray-100">

                Produk Saya

            </a>

        </nav>

        @endif

        <div class="absolute bottom-5 left-4">

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button
                    class="border px-8 py-2 rounded-lg bg-white hover:bg-gray-50">

                    Keluar Sesi

                </button>

            </form>

        </div>

    </aside>

    <!-- CONTENT -->

    <main class="flex-1 p-10">

        <!-- BANNER -->

        <div
        class="rounded-3xl overflow-hidden bg-gradient-to-r from-green-900 via-green-700 to-green-500 text-white p-8">

            <span class="bg-green-600 px-4 py-2 rounded-full text-sm">

                {{ $user->role }} Panel

            </span>

            <h1 class="text-5xl font-bold mt-5">

                Selamat Datang kembali,

                <span class="text-green-200">
                    {{ strtolower($user->nama_lengkap) }}
                </span>

            </h1>

            <p class="mt-4 text-green-100">

                Berikut adalah rangkuman performa dan aktivitas ekosistem
                AgriConnect Anda hari ini.

            </p>

        </div>

        <!-- CARD -->

        <div class="grid md:grid-cols-3 gap-6 mt-8">

            <div class="bg-white rounded-2xl p-6 shadow">

                <div class="text-green-700 font-semibold">

                    PESANAN SAYA

                </div>

                <div class="text-5xl font-bold mt-3">

                    0

                </div>

            </div>

            <div class="bg-white rounded-2xl p-6 shadow">

                <div class="text-green-700 font-semibold">

                    ISI KERANJANG

                </div>

                <div class="text-5xl font-bold mt-3">

                    0

                </div>

            </div>

            <div class="bg-white rounded-2xl p-6 shadow">

                <div class="text-green-700 font-semibold">

                    MINAT LAHAN

                </div>

                <div class="text-5xl font-bold mt-3">

                    0

                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>
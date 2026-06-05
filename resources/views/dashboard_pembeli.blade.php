<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Pembeli</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>

body{
    background:#f3f5f9;
}

.sidebar{
    width:220px;
    min-height:100vh;
}

.card{
    background:white;
    border-radius:18px;
    border:1px solid #d7f0e0;
}

</style>

</head>
<body>

<div class="flex">

    {{-- SIDEBAR --}}
    <div class="sidebar bg-white border-r flex flex-col justify-between">

        <div>

            <div class="p-6">

                <h1 class="font-bold text-xl">
                    AgriConnect
                </h1>

            </div>

            <div class="px-6 py-4 border-t border-b">

                <div class="font-semibold">
                    {{ $user->nama_lengkap }}
                </div>

                <div class="text-xs text-gray-500 uppercase">
                    PEMBELI
                </div>

            </div>

            <div class="p-4">

                <div class="text-xs text-gray-400 mb-2">
                    MENU UTAMA
                </div>

                <a href="{{ route('dashboard') }}"
                   class="block bg-slate-900 text-white p-3 rounded-xl mb-3">
                    Dashboard
                </a>

                <div class="text-xs text-gray-400 mt-6 mb-2">
                    LAHAN PRE-PANEN
                </div>

                <a href="#" class="block p-2">
                    Cari Lahan
                </a>

                <a href="#" class="block p-2">
                    Status Minat
                </a>

                <div class="text-xs text-gray-400 mt-6 mb-2">
                    PASAR MANDIRI
                </div>

                <a href="{{ route('produk.index') }}" class="block p-2">
                    Belanja Produk
                </a>

                <a href="/keranjang" class="block p-2">
                    Keranjang
                </a>

                <a href="/pesanan" class="block p-2">
                    Pesanan Saya
                </a>

            </div>

        </div>

        {{-- LOGOUT --}}
        <div class="p-4">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="w-full border rounded-xl py-3 bg-white hover:bg-gray-100">
                    Keluar Sesi
                </button>

            </form>

        </div>

    </div>

    {{-- CONTENT --}}
    <div class="flex-1 p-8">

        {{-- HERO --}}
        <div
            class="rounded-3xl overflow-hidden p-8 text-white"
            style="
            background:
            linear-gradient(
            90deg,
            #014d3b 0%,
            #04694f 60%,
            rgba(0,0,0,.2) 100%
            ),
            url('https://images.unsplash.com/photo-1500937386664-56d1dfef3854');
            background-size:cover;
            background-position:center;
            ">

            <div class="inline-block bg-green-800 px-4 py-2 rounded-full text-sm">
                Pembeli Panel
            </div>

            <h1 class="text-4xl font-bold mt-4">
                Selamat Datang kembali,
                {{ $user->nama_lengkap }}!
            </h1>

            <p class="mt-3">
                Berikut adalah rangkuman performa dan aktivitas ekosistem AgriConnect Anda hari ini.
            </p>

        </div>

        {{-- CARD --}}
        <div class="grid md:grid-cols-3 gap-6 mt-8">

            <div class="card p-6">

                <div class="text-green-700 text-sm font-semibold">
                    PESANAN SAYA
                </div>

                <div class="text-5xl font-bold mt-3">
                    {{ $jumlahPesanan }}
                </div>

            </div>

            <div class="card p-6">

                <div class="text-yellow-600 text-sm font-semibold">
                    ISI KERANJANG
                </div>

                <div class="text-5xl font-bold mt-3">
                    {{ $jumlahProduk }}
                </div>

            </div>

            <div class="card p-6">

                <div class="text-blue-600 text-sm font-semibold">
                    MINAT LAHAN
                </div>

                <div class="text-5xl font-bold mt-3">
                    {{ $jumlahLahan }}
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
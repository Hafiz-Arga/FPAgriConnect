<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-10">

    <div class="bg-white p-6 rounded shadow">

        <h1 class="text-2xl font-bold mb-5">
            Tambah Produk
        </h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST">

            @csrf

            <div class="mb-4">
                <label class="block mb-2">Nama Produk</label>

                <input type="text"
                       name="nama_produk"
                       value="{{ old('nama_produk') }}"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block mb-2">Kategori</label>

                <input type="text"
                       name="kategori"
                       value="{{ old('kategori') }}"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block mb-2">Harga</label>

                <input type="number"
                       name="harga"
                       value="{{ old('harga') }}"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block mb-2">Stok</label>

                <input type="number"
                       name="stok"
                       value="{{ old('stok') }}"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block mb-2">Deskripsi</label>

                <textarea name="deskripsi"
                          rows="4"
                          class="w-full border p-2 rounded">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="flex gap-2">

                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>

                <a href="{{ route('produk.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
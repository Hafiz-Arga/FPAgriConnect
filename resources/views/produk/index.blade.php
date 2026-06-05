<!DOCTYPE html>
<html>
<head>
    <title>Produk Saya</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10">

    <div class="bg-white p-6 rounded shadow">

        <div class="flex justify-between">

            <h1 class="text-2xl font-bold">
                Produk Saya
            </h1>

            <a href="/produk/create"
               class="bg-green-600 text-white px-4 py-2 rounded">
                Tambah Produk
            </a>

        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mt-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full mt-5 border">

            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2">Nama</th>
                    <th class="p-2">Kategori</th>
                    <th class="p-2">Harga</th>
                    <th class="p-2">Stok</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($produk as $item)

                <tr class="border">

                    <td class="p-2">
                        {{ $item->nama_produk }}
                    </td>

                    <td class="p-2">
                        {{ $item->kategori }}
                    </td>

                    <td class="p-2">
                        Rp {{ number_format($item->harga) }}
                    </td>

                    <td class="p-2">
                        {{ $item->stok }}
                    </td>

                    <td class="p-2">

                        <a href="/produk/{{ $item->id }}/edit"
                           class="bg-yellow-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form
                            action="/produk/{{ $item->id }}"
                            method="POST"
                            class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Hapus produk?')"
                                class="bg-red-500 text-white px-3 py-1 rounded">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
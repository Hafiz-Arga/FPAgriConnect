<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10">

    <div class="bg-white p-6 rounded shadow">

        <h1 class="text-2xl font-bold mb-5">
            Keranjang Belanja
        </h1>

        <table class="w-full border">

            <thead>

            <tr class="bg-gray-200">
                <th class="p-2">Produk</th>
                <th class="p-2">Harga</th>
                <th class="p-2">Jumlah</th>
                <th class="p-2">Subtotal</th>
                <th class="p-2">Aksi</th>
            </tr>

            </thead>

            <tbody>

            @php
                $total = 0;
            @endphp

            @foreach($items as $item)

            @php
                $subtotal =
                    $item->produk->harga *
                    $item->jumlah;

                $total += $subtotal;
            @endphp

            <tr>

                <td class="p-2">
                    {{ $item->produk->nama_produk }}
                </td>

                <td class="p-2">
                    Rp {{ number_format($item->produk->harga) }}
                </td>

                <td class="p-2">
                    {{ $item->jumlah }}
                </td>

                <td class="p-2">
                    Rp {{ number_format($subtotal) }}
                </td>

                <td class="p-2">

                    <form
                        action="/keranjang/{{ $item->id }}"
                        method="POST">

                        @csrf
                        @method('DELETE')

                        <button
                            class="bg-red-500 text-white px-3 py-1 rounded">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>

        <div class="mt-5">

            <h3 class="text-xl font-bold">
                Total :
                Rp {{ number_format($total) }}
            </h3>

            <a
                href="/checkout"
                class="bg-green-600 text-white px-4 py-2 rounded mt-3 inline-block">

                Checkout

            </a>

        </div>

    </div>

</div>

</body>
</html>
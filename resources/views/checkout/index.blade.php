<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10">

    <div class="bg-white p-6 rounded shadow">

        <h1 class="text-2xl font-bold mb-5">
            Konfirmasi Checkout
        </h1>

        @php
            $total = 0;
        @endphp

        @foreach($items as $item)

            @php
                $total +=
                ($item->produk->harga *
                 $item->jumlah);
            @endphp

            <div class="border-b py-3">

                <b>
                    {{ $item->produk->nama_produk }}
                </b>

                <br>

                {{ $item->jumlah }}
                x

                Rp {{ number_format($item->produk->harga) }}

            </div>

        @endforeach

        <div class="mt-5">

            <h3 class="text-xl font-bold">

                Total Bayar :
                Rp {{ number_format($total) }}

            </h3>

        </div>

        <form
            action="/checkout"
            method="POST"
            class="mt-5">

            @csrf

            <button
                class="bg-green-600 text-white px-5 py-2 rounded">

                Buat Pesanan

            </button>

        </form>

    </div>

</div>

</body>
</html>
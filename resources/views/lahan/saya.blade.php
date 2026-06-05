@extends('layouts.app')

@section('title', 'Lahan Saya')

@section('content')

<div class="p-6">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                Lahan Saya
            </h1>

            <p class="text-gray-500">
                Kelola seluruh lahan pre-panen yang telah Anda daftarkan.
            </p>
        </div>

    </div>

    @if($lahan->count())

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($lahan as $item)

                <div class="bg-white rounded-xl border shadow-sm overflow-hidden">

                    {{-- FOTO --}}
                    @if($item->foto_lahan)

                        <img
                            src="{{ asset('uploads/'.$item->foto_lahan) }}"
                            class="w-full h-52 object-cover"
                            alt="{{ $item->komoditas }}"
                        >

                    @else

                        <div class="w-full h-52 bg-gray-200 flex items-center justify-center">
                            Tidak Ada Foto
                        </div>

                    @endif

                    <div class="p-4">

                        <h3 class="font-bold text-lg">
                            {{ $item->komoditas }}
                        </h3>

                        <div class="mt-3 text-sm space-y-2">

                            <p>
                                <b>Luas:</b>
                                {{ $item->luas_lahan }}
                            </p>

                            <p>
                                <b>Panen:</b>
                                {{ \Carbon\Carbon::parse($item->estimasi_panen)->format('d M Y') }}
                            </p>

                            <p>
                                <b>Status Listing:</b>

                                @if($item->status_listing == 'Buka')
                                    <span class="text-green-600 font-semibold">
                                        Buka
                                    </span>
                                @else
                                    <span class="text-red-600 font-semibold">
                                        Tutup
                                    </span>
                                @endif
                            </p>

                            <p>
                                <b>Status Verifikasi:</b>

                                @if($item->status == 'approved')
                                    <span class="text-green-600 font-semibold">
                                        Approved
                                    </span>
                                @elseif($item->status == 'pending')
                                    <span class="text-yellow-600 font-semibold">
                                        Pending
                                    </span>
                                @else
                                    <span class="text-red-600 font-semibold">
                                        Rejected
                                    </span>
                                @endif
                            </p>

                            <p>
                                <b>Harga:</b><br>

                                Rp {{ number_format($item->harga_min,0,',','.') }}
                                -
                                Rp {{ number_format($item->harga_max,0,',','.') }}
                            </p>

                        </div>

                        <div class="mt-4">

                            <a
                                href="{{ route('lahan.show',$item->id) }}"
                                class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded"
                            >
                                Detail
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="bg-white p-10 rounded-xl border text-center">

            <h3 class="font-bold text-lg mb-2">
                Belum Ada Lahan
            </h3>

            <p class="text-gray-500">
                Anda belum memiliki data lahan.
            </p>

        </div>

    @endif

</div>

@endsection
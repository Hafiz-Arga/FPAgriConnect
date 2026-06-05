@extends('layouts.app')

@section('title', 'Detail Lahan')

@section('content')

<div class="flex-1 p-6 bg-gray-100">

    <a href="{{ route('lahan.index') }}"
       class="text-green-600 mb-4 inline-block">
        ← Kembali
    </a>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- DETAIL LAHAN --}}
        <div class="bg-white p-6 rounded shadow">

            @if($lahan->foto_lahan)
                <img
                    src="{{ asset('uploads/' . $lahan->foto_lahan) }}"
                    class="w-full h-60 object-cover rounded mb-4"
                    alt="{{ $lahan->komoditas }}"
                >
            @else
                <div class="w-full h-60 bg-gray-200 rounded flex items-center justify-center mb-4">
                    <span class="text-gray-500">
                        Tidak ada foto lahan
                    </span>
                </div>
            @endif

            <h2 class="text-xl font-bold">
                {{ $lahan->komoditas }}
            </h2>

            <p class="text-gray-600 mt-2">
                {{ $lahan->deskripsi }}
            </p>

            <div class="mt-4 space-y-2 text-sm">

                <p>
                    <b>Luas:</b>
                    {{ $lahan->luas_lahan }}
                </p>

                <p>
                    <b>Panen:</b>
                    {{ \Carbon\Carbon::parse($lahan->estimasi_panen)->format('d M Y') }}
                </p>

                <p>
                    <b>Alamat:</b>
                    {{ $lahan->alamat_lahan }}
                </p>

                @if($lahan->link_gmaps)
                    <div class="mt-2">
                        <a href="{{ $lahan->link_gmaps }}"
                           target="_blank"
                           class="inline-block bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                            📍 Lihat di Google Maps
                        </a>
                    </div>
                @endif

                <p>
                    <b>Harga:</b>
                    Rp {{ number_format($lahan->harga_min, 0, ',', '.') }}
                    -
                    Rp {{ number_format($lahan->harga_max, 0, ',', '.') }}
                </p>

            </div>

        </div>

        {{-- PROFIL PETANI + MINAT --}}
        <div class="bg-white p-6 rounded shadow">

            <h3 class="font-bold mb-2">
                Petani
            </h3>

            <p>
                {{ $lahan->petani->nama_lengkap }}
            </p>

            <p class="text-sm text-gray-500">
                {{ $lahan->petani->email }}
            </p>

            <hr class="my-4">

            {{-- SUDAH AJUKAN MINAT --}}
            @if($pengajuan)

                <div class="bg-yellow-100 p-3 rounded text-sm">
                    Anda sudah mengajukan minat.
                    <br>
                    Status:
                    <b>{{ $pengajuan->status }}</b>
                </div>

                {{-- CHAT PETANI --}}
                <a href="{{ route('chat.index', $lahan->petani->id) }}"
                   class="inline-block mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Chat Petani
                </a>

            @else

                {{-- FORM AJUKAN MINAT --}}
                <form method="POST"
                      action="{{ route('pengajuan-minat.store', $lahan->id) }}">

                    @csrf

                    <textarea
                        name="pesan_singkat"
                        required
                        class="w-full border p-2 rounded mb-3"
                        placeholder="Tulis pesan ke petani..."></textarea>

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                        Ajukan Minat
                    </button>

                </form>

            @endif

        </div>

    </div>

</div>

@endsection
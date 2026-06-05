@extends('layouts.app')

@section('title', 'Peminat Lahan')

@section('content')

<div class="p-6">

    <div class="mb-6">

        <h1 class="text-2xl font-bold">
            Peminat Lahan
        </h1>

        <p class="text-gray-500">
            Daftar pembeli yang mengajukan minat terhadap lahan Anda.
        </p>

    </div>

    @if($pengajuan->count())

        <div class="bg-white rounded-xl border overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="text-left p-4">
                            Pembeli
                        </th>

                        <th class="text-left p-4">
                            Lahan
                        </th>

                        <th class="text-left p-4">
                            Pesan
                        </th>

                        <th class="text-left p-4">
                            Status
                        </th>

                        <th class="text-left p-4">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($pengajuan as $item)

                        <tr class="border-t">

                            <td class="p-4">

                                <div class="font-semibold">
                                    {{ $item->pembeli->nama_lengkap }}
                                </div>

                                <div class="text-sm text-gray-500">
                                    {{ $item->pembeli->email }}
                                </div>

                            </td>

                            <td class="p-4">

                                {{ $item->lahan->komoditas }}

                            </td>

                            <td class="p-4">

                                {{ $item->pesan }}

                            </td>

                            <td class="p-4">

                                @if($item->status == 'Menunggu')

                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-sm">
                                        Menunggu
                                    </span>

                                @elseif($item->status == 'Dipilih')

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded text-sm">
                                        Dipilih
                                    </span>

                                @elseif($item->status == 'Dikonfirmasi')

                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-sm">
                                        Dikonfirmasi
                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded text-sm">
                                        Ditolak
                                    </span>

                                @endif

                            </td>

                            <td class="p-4">

                                <a
                                    href="{{ route('chat.index', $item->pembeli->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded"
                                >
                                    Chat
                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="bg-white p-10 rounded-xl border text-center">

            <h3 class="font-bold text-lg mb-2">
                Belum Ada Peminat
            </h3>

            <p class="text-gray-500">
                Saat ini belum ada pembeli yang mengajukan minat.
            </p>

        </div>

    @endif

</div>

@endsection
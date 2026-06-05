@extends('layouts.app')

@section('title', 'Cari Lahan')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

    #cari-lahan-scope,
    #cari-lahan-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont,
            'Segoe UI', sans-serif !important;
    }
</style>

<main id="cari-lahan-scope"
      class="flex-1 flex flex-col h-full overflow-hidden bg-[#f8fafc] pt-10 md:pt-0">

    <header class="md:hidden bg-white border-b border-slate-100 p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold tracking-tight text-emerald-600 flex items-center gap-2">
            <svg class="w-6 h-6 text-emerald-500"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 5.657a9 9 0 11-18 0 9 9 0 0118 0z">
                </path>
            </svg>
            TaniDirect
        </h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-8">

        <div class="max-w-6xl mx-auto space-y-6">

            {{-- HEADER --}}
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 border-b border-slate-100 pb-5">

                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                        Jelajahi Lahan Pre-Panen
                    </h2>

                    <p class="text-sm text-slate-400 mt-1">
                        Temukan kontrak komoditas tani terbaik dan ajukan pendanaan minat sebelum masa panen raya.
                    </p>
                </div>

                {{-- SEARCH --}}
                <form action="{{ route('lahan.index') }}"
                      method="GET"
                      class="w-full lg:w-auto flex items-center gap-2">

                    <div class="relative flex-1 lg:w-72">

                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                </path>
                            </svg>
                        </span>

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari komoditas atau lokasi..."
                               class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150 shadow-2xs placeholder-slate-400">
                    </div>

                    <button type="submit"
                            class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm shadow-emerald-600/10">
                        Cari
                    </button>

                    @if(request('search'))
                        <a href="{{ route('lahan.index') }}"
                           class="px-4 py-2.5 bg-slate-200/70 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition duration-150 flex items-center justify-center shrink-0">
                            Reset
                        </a>
                    @endif

                </form>

            </div>

            {{-- LIST LAHAN --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($lahan as $row)

                    <div class="bg-white rounded-[2rem] border border-emerald-100/20 shadow-xs overflow-hidden flex flex-col hover:shadow-md group transition duration-300">

                        {{-- FOTO --}}
                        <div class="relative h-44 w-full bg-slate-100 overflow-hidden shrink-0">

                            @if($row->foto_lahan)

                                <img src="{{ asset('uploads/'.$row->foto_lahan) }}"
                                     alt="{{ $row->komoditas }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            @else

                                <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 gap-1.5">

                                    <svg class="w-8 h-8"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.5"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>

                                    <span class="text-[10px] font-bold uppercase tracking-wide">
                                        Gambar tidak tersedia
                                    </span>

                                </div>

                            @endif

                            @if($row->bisa_nego)

                                <div class="absolute top-3 right-3 px-2.5 py-1 bg-amber-500 text-white text-[10px] font-extrabold tracking-wide uppercase rounded-lg shadow-xs border border-amber-400">
                                    Bisa Nego
                                </div>

                            @endif

                        </div>

                        {{-- CONTENT --}}
                        <div class="p-5 flex-1 flex flex-col justify-between gap-4">

                            <div class="space-y-3">

                                <div>

                                    <h3 class="font-bold text-base text-slate-800 leading-snug tracking-tight group-hover:text-emerald-600 transition duration-150">
                                        {{ $row->komoditas }}
                                    </h3>

                                    <p class="text-[11px] text-slate-400 font-semibold mt-1 flex items-center gap-1.5">

                                        <svg class="w-3.5 h-3.5 text-slate-300"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>

                                        Petani:
                                        <span class="text-emerald-600 font-bold">
                                            {{ $row->petani->nama_lengkap }}
                                        </span>

                                    </p>

                                </div>

                                <div class="text-[11px] text-slate-500 font-semibold space-y-2 bg-slate-50 border border-slate-100 rounded-xl p-3">

                                    <div class="flex items-start gap-2">

                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                            </path>
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                            </path>
                                        </svg>

                                        <span class="truncate">
                                            {{ $row->alamat_lahan }}
                                        </span>

                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span>
                                            Luas: {{ $row->luas_lahan }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span>
                                            Panen:
                                            <span class="font-bold text-slate-800">
                                                {{ \Carbon\Carbon::parse($row->estimasi_panen)->format('d M Y') }}
                                            </span>
                                        </span>
                                    </div>

                                </div>

                            </div>

                            <div class="pt-3 border-t border-slate-100 space-y-3">

                                <div>

                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">
                                        Estimasi Batas Harga:
                                    </span>

                                    <p class="font-extrabold text-sm text-emerald-600 mt-0.5">

                                        Rp {{ number_format($row->harga_min,0,',','.') }}

                                        <span class="font-normal text-slate-300 mx-1">
                                            -
                                        </span>

                                        Rp {{ number_format($row->harga_max,0,',','.') }}

                                    </p>

                                </div>

                                <a href="{{ route('lahan.show',$row->id) }}"
                                   class="block w-full text-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-bold rounded-xl text-xs transition duration-150 shadow-2xs">
                                    Lihat Detail & Ajukan Minat
                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full bg-white rounded-[2rem] p-12 text-center border border-emerald-100/20 shadow-xs">

                        <div class="w-14 h-14 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center mb-4 mx-auto text-slate-300">

                            <svg class="w-7 h-7"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                </path>
                            </svg>

                        </div>

                        <h3 class="text-base font-bold text-slate-800">
                            Lahan Tidak Ditemukan
                        </h3>

                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                            Tidak ada data lahan yang sesuai.
                        </p>

                    </div>

                @endforelse

            </div>

            {{-- PAGINATION --}}
            @if($lahan->hasPages())
                <div class="mt-8">
                    {{ $lahan->withQueryString()->links() }}
                </div>
            @endif

        </div>

    </div>

</main>

@endsection
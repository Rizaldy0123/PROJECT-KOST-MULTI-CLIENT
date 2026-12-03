```blade
@extends('layouts.penghuni')

@section('title', 'Notifikasi - KostWangi')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Notifikasi</h2>
        <p class="text-sm text-gray-500 mt-1">
            Informasi terbaru terkait kost Anda.
        </p>
    </div>

    {{-- Daftar Notifikasi --}}
    <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 space-y-4">

        @forelse($notifications as $notification)
            @php
                $sudahDibaca = (bool) $notification->status_baca;
            @endphp

            <div class="p-4 rounded-lg border flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4
                {{ $sudahDibaca
                    ? 'bg-gray-50 border-gray-200'
                    : 'bg-blue-50/70 border-blue-200' }}">

                <div class="min-w-0 flex-1 space-y-2">

                    {{-- Status dan Informasi --}}
                    <div class="flex flex-wrap items-center gap-2">

                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                            {{ $sudahDibaca
                                ? 'bg-gray-200 text-gray-600'
                                : 'bg-blue-600 text-white' }}">
                            {{ $sudahDibaca ? 'Sudah Dibaca' : 'Baru' }}
                        </span>

                        <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                            {{ $notification->tipe_notifikasi }}
                        </span>

                        <span class="text-xs text-gray-400">
                            {{ $notification->created_at?->diffForHumans() }}
                        </span>

                    </div>

                    {{-- Isi Notifikasi --}}
                    <p class="text-sm leading-relaxed break-words
                        {{ $sudahDibaca
                            ? 'text-gray-600'
                            : 'text-gray-900 font-semibold' }}">
                        {{ $notification->pesan }}
                    </p>

                </div>

                {{-- Tombol Tandai Dibaca --}}
                @if(!$sudahDibaca)
                    <form
                        action="{{ route('penghuni.notifikasi.baca', $notification->id) }}"
                        method="POST"
                        class="w-full sm:w-auto sm:shrink-0"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center
                                   text-xs font-medium text-blue-600 hover:text-blue-800
                                   bg-white border border-blue-200 hover:bg-blue-50
                                   px-4 py-2 rounded-lg transition
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Tandai Dibaca
                        </button>
                    </form>
                @endif

            </div>

        @empty
            <div class="text-center py-10">
                <p class="text-gray-500 text-sm">
                    Belum ada notifikasi.
                </p>
            </div>
        @endforelse

    </section>
</div>
@endsection
```
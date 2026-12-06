
@extends('layouts.admin')

@section('title', 'Pengajuan Perpanjangan')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <h1 class="text-2xl font-bold mb-5">
        Pengajuan Perpanjangan Sewa
    </h1>

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead>
                <tr class="border-b text-left">
                    <th class="p-3">Penghuni</th>
                    <th class="p-3">Kamar</th>
                    <th class="p-3">Akhir Lama</th>
                    <th class="p-3">Akhir Baru</th>
                    <th class="p-3">Biaya</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($extensions as $extension)

                    <tr class="border-b">

                        <td class="p-3">
                            {{ $extension->contract->user->user->name ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $extension->contract->room->nomor_kamar ?? '-' }}
                        </td>

                        <td class="p-3">
                            {{ $extension->tanggal_akhir_lama->format('d-m-Y') }}
                        </td>

                        <td class="p-3">
                            {{ $extension->tanggal_akhir_baru->format('d-m-Y') }}
                        </td>

                        <td class="p-3">
                            Rp{{ number_format(
                                $extension->total_biaya,
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td class="p-3">
                            {{ ucfirst(str_replace(
                                '_',
                                ' ',
                                $extension->status
                            )) }}
                        </td>

                        <td class="p-3">

                            @if($extension->status === 'menunggu')

                                <form
                                    action="{{ route(
                                        'admin.perpanjangan.approve',
                                        $extension
                                    ) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button class="text-green-600">
                                        Setujui
                                    </button>
                                </form>

                                <form
                                    action="{{ route(
                                        'admin.perpanjangan.reject',
                                        $extension
                                    ) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button class="text-red-600">
                                        Tolak
                                    </button>
                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="p-5 text-center">
                            Belum ada pengajuan perpanjangan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

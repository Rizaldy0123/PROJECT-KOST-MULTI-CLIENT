@extends('layouts.penghuni')
@section('title', 'Detail Kamar ' . $room->nomor_kamar)

@section('content')
    <div class="mb-6">
        <a href="{{ route('penghuni.dashboard') }}" class="text-sm text-blue-600 hover:underline">
            &larr; Kembali ke Daftar Kost & Kamar
        </a>
    </div>

    @php
        // Kumpulkan semua foto kamar + seluruh galeri foto properti kost agar bisa digeser dalam satu carousel
        $galleryPhotos = collect();

        foreach ($room->photos as $photo) {
            $url = \App\Models\Room::resolvePhotoUrl($photo->photo_path);
            if ($url && !$galleryPhotos->contains('url', $url)) {
                $galleryPhotos->push([
                    'url'   => $url,
                    'label' => 'Foto Kamar ' . $room->nomor_kamar,
                ]);
            }
        }

        if ($room->foto) {
            $roomMainUrl = \App\Models\Room::resolvePhotoUrl($room->foto);
            if ($roomMainUrl && !$galleryPhotos->contains('url', $roomMainUrl)) {
                $galleryPhotos->push([
                    'url'   => $roomMainUrl,
                    'label' => 'Foto Kamar ' . $room->nomor_kamar,
                ]);
            }
        }

        if ($room->property) {
            foreach ($room->property->photos as $propPhoto) {
                $propPhotoUrl = \App\Models\Room::resolvePhotoUrl($propPhoto->photo_path);
                if ($propPhotoUrl && !$galleryPhotos->contains('url', $propPhotoUrl)) {
                    $galleryPhotos->push([
                        'url'   => $propPhotoUrl,
                        'label' => 'Foto Area ' . ($room->property->nama_properti ?? 'Kost'),
                    ]);
                }
            }

            $rawPropPhoto = $room->property->foto
                ?? $room->property->gambar
                ?? $room->property->image
                ?? null;

            $propUrl = \App\Models\Room::resolvePhotoUrl($rawPropPhoto);
            if ($propUrl && !$galleryPhotos->contains('url', $propUrl)) {
                $galleryPhotos->push([
                    'url'   => $propUrl,
                    'label' => 'Foto Area ' . ($room->property->nama_properti ?? 'Kost'),
                ]);
            }
        }
    @endphp

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        {{-- Galeri Carousel Multi-Foto (Bisa Digeser, Panah Kiri/Kanan, Klik Thumbnail, & Klik untuk Fullscreen Zoom) --}}
        <div class="p-6 border-b bg-gray-50">
            @if ($galleryPhotos->count() > 0)
                <div id="roomCarousel" class="relative w-full h-80 sm:h-96 bg-gray-200 rounded-xl overflow-hidden select-none group">
                    {{-- Track Gambar Horizontal --}}
                    <div id="carouselTrack" class="flex w-full h-full transition-transform duration-300 ease-out">
                        @foreach ($galleryPhotos as $index => $item)
                            <div class="w-full h-full flex-shrink-0 relative">
                                <img src="{{ $item['url'] }}"
                                    alt="{{ $item['label'] }}"
                                    data-open-lightbox="{{ $index }}"
                                    title="Klik untuk memperbesar gambar"
                                    class="carousel-zoom-trigger w-full h-full object-cover cursor-zoom-in transition-transform duration-300 group-hover:scale-[1.01]">

                                <span class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-sm text-white text-xs px-3 py-1 rounded-full pointer-events-none">
                                    {{ $item['label'] }}
                                </span>

                                {{-- Petunjuk Klik Perbesar --}}
                                <button type="button"
                                    data-open-lightbox="{{ $index }}"
                                    class="absolute bottom-3 right-3 bg-black/60 hover:bg-black/80 backdrop-blur-sm text-white text-xs px-3 py-1 rounded-full flex items-center gap-1.5 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0zM11 8v6m-3-3h6" />
                                    </svg>
                                    Perbesar
                                </button>
                            </div>
                        @endforeach
                    </div>

                    {{-- Indikator Jumlah Foto (Pojok Kanan Atas) --}}
                    <span id="carouselCounter"
                        class="absolute top-3 right-3 bg-black/65 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full pointer-events-none">
                        1 / {{ $galleryPhotos->count() }}
                    </span>

                    @if ($galleryPhotos->count() > 1)
                        {{-- Tombol Geser Sebelumnya (Glassmorphism) --}}
                        <button type="button" id="prevPhotoBtn" aria-label="Foto sebelumnya"
                            class="absolute left-3.5 top-1/2 -translate-y-1/2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/85 backdrop-blur-md text-slate-800 shadow-lg ring-1 ring-black/5 transition-all duration-200 hover:bg-white hover:scale-110 active:scale-95 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        {{-- Tombol Geser Berikutnya (Glassmorphism) --}}
                        <button type="button" id="nextPhotoBtn" aria-label="Foto berikutnya"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/85 backdrop-blur-md text-slate-800 shadow-lg ring-1 ring-black/5 transition-all duration-200 hover:bg-white hover:scale-110 active:scale-95 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>

                        {{-- Indikator Titik (Pagination Dots) --}}
                        <div class="absolute bottom-3.5 left-1/2 -translate-x-1/2 z-10 flex items-center gap-1.5 rounded-full bg-black/45 backdrop-blur-sm px-3 py-1.5">
                            @foreach ($galleryPhotos as $index => $item)
                                <button type="button"
                                    data-slide="{{ $index }}"
                                    aria-label="Ke foto {{ $index + 1 }}"
                                    class="carousel-dot h-2 rounded-full transition-all duration-200 {{ $index === 0 ? 'w-5 bg-white' : 'w-2 bg-white/50 hover:bg-white/80' }}">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Deretan Thumbnail di Bawah Carousel --}}
                @if ($galleryPhotos->count() > 1)
                    <div class="flex gap-3 overflow-x-auto pt-3 pb-1">
                        @foreach ($galleryPhotos as $index => $item)
                            <button type="button"
                                data-slide="{{ $index }}"
                                class="carousel-thumb flex-shrink-0 w-24 h-16 rounded-lg overflow-hidden border-2 transition {{ $index === 0 ? 'border-blue-600 ring-2 ring-blue-200' : 'border-transparent opacity-70 hover:opacity-100' }}">
                                <img src="{{ $item['url'] }}" alt="{{ $item['label'] }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="w-full h-60 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-sm">
                    Foto kamar maupun foto properti kost belum tersedia
                </div>
            @endif
        </div>

        {{-- Informasi Harga, Status Ketersediaan & Fasilitas --}}
        <div class="p-6 space-y-6">
            <div class="flex flex-wrap justify-between items-start gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                        {{ $room->property->nama_properti ?? 'KostWangi' }} &bull; Lantai {{ $room->lantai ?? 1 }}
                    </p>
                    <h1 class="text-2xl font-bold text-gray-800 mt-1">
                        Kamar {{ $room->nomor_kamar }} &mdash; {{ $room->roomType->nama_tipe ?? 'Reguler' }}
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $room->property->alamat ?? '-' }}
                    </p>
                </div>

                <div class="text-left sm:text-right">
                    @if($room->status === 'tersedia')
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700">
                            Tersedia
                        </span>
                    @elseif($room->status === 'terisi')
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700">
                            Sudah Terisi
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-700">
                            Dalam Perbaikan
                        </span>
                    @endif

                    <p class="text-2xl font-bold text-blue-600 mt-2">
                        Rp{{ number_format($room->harga, 0, ',', '.') }}
                        <span class="text-xs font-normal text-gray-500">/ bulan</span>
                    </p>
                </div>
            </div>

            {{-- Daftar Fasilitas Kamar --}}
            <div class="border-t pt-5">
                <h2 class="text-sm font-bold text-gray-800 mb-3">Fasilitas Kamar</h2>
                <div class="flex flex-wrap gap-2">
                    @php
                        $rawFasilitas = $room->fasilitas ?? $room->roomType->fasilitas ?? '';
                        $listFasilitas = array_filter(array_map('trim', explode(',', $rawFasilitas)));
                    @endphp

                    @forelse($listFasilitas as $item)
                        <span class="px-3 py-1.5 bg-gray-100 text-gray-700 text-xs font-medium rounded-lg">
                            {{ $item }}
                        </span>
                    @empty
                        <p class="text-sm text-gray-500">Fasilitas standar kamar kost.</p>
                    @endforelse
                </div>
            </div>

            {{-- Deskripsi Properti --}}
            @if($room->property && $room->property->deskripsi)
                <div class="border-t pt-5">
                    <h2 class="text-sm font-bold text-gray-800 mb-1">Tentang Properti</h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $room->property->deskripsi }}
                    </p>
                </div>
            @endif

            {{-- Tombol Aksi Sewa --}}
            <div class="border-t pt-5 flex items-center justify-between">
                <a href="{{ route('penghuni.dashboard') }}" class="text-sm text-gray-600 hover:underline">
                    Lihat Kamar Lainnya
                </a>

                @if($room->status === 'tersedia')
                    <a href="{{ route('penghuni.sewa.create', ['room_id' => $room->id]) }}"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition">
                        Ajukan Sewa Kamar Ini
                    </a>
                @else
                    <button type="button" disabled
                        class="px-5 py-2.5 bg-gray-300 text-gray-600 text-sm font-semibold rounded-lg cursor-not-allowed">
                        Kamar Tidak Tersedia
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- MODAL LIGHTBOX FULLSCREEN & ZOOM GAMBAR                               --}}
    {{-- ===================================================================== --}}
    @if ($galleryPhotos->count() > 0)
        <div id="photoLightbox"
            class="fixed inset-0 z-50 hidden bg-black/92 backdrop-blur-md flex flex-col justify-between select-none"
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau Gambar Layar Penuh">

            {{-- Bar Atas: Info Foto, Kontrol Zoom (+ / - / Reset), & Tombol Close (X) --}}
            <div class="flex items-center justify-between px-4 sm:px-6 py-4 text-white z-20">
                <div class="flex items-center gap-3">
                    <span id="lightboxCounter" class="text-xs font-semibold bg-white/15 px-3 py-1 rounded-full">
                        1 / {{ $galleryPhotos->count() }}
                    </span>
                    <span id="lightboxLabel" class="text-sm font-medium text-gray-200 truncate max-w-[180px] sm:max-w-md">
                        {{ $galleryPhotos->first()['label'] ?? '' }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    {{-- Zoom Out (-) --}}
                    <button type="button" id="zoomOutBtn" title="Perkecil (Zoom Out)"
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15 hover:bg-white/25 text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0zM8 11h6" />
                        </svg>
                    </button>

                    {{-- Indikator Persentase Zoom / Reset --}}
                    <button type="button" id="zoomResetBtn" title="Reset Ukuran (100%)"
                        class="px-3 h-10 rounded-full bg-white/15 hover:bg-white/25 text-xs font-semibold text-white transition">
                        100%
                    </button>

                    {{-- Zoom In (+) --}}
                    <button type="button" id="zoomInBtn" title="Perbesar (Zoom In)"
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15 hover:bg-white/25 text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0zM11 8v6m-3-3h6" />
                        </svg>
                    </button>

                    {{-- Tombol Close (X) --}}
                    <button type="button" id="closeLightboxBtn" aria-label="Tutup pratinjau gambar" title="Tutup (Esc)"
                        class="ml-2 flex h-10 w-10 items-center justify-center rounded-full bg-red-600/85 hover:bg-red-600 text-white shadow-lg transition transform hover:scale-105 active:scale-95">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Area Utama Gambar Fullscreen --}}
            <div id="lightboxStage" class="relative flex-1 flex items-center justify-center overflow-hidden px-4 sm:px-16">
                <img id="lightboxImage"
                    src=""
                    alt="Pratinjau Penuh"
                    draggable="false"
                    class="max-h-[80vh] max-w-full object-contain rounded-lg shadow-2xl cursor-zoom-in transition-transform duration-150 ease-out">

                @if ($galleryPhotos->count() > 1)
                    {{-- Tombol Sebelumnya di Layar Penuh --}}
                    <button type="button" id="lightboxPrevBtn" aria-label="Foto sebelumnya"
                        class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 flex h-11 w-11 items-center justify-center rounded-full bg-white/20 hover:bg-white/35 backdrop-blur-md text-white shadow-lg transition hover:scale-110 active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </button>

                    {{-- Tombol Berikutnya di Layar Penuh --}}
                    <button type="button" id="lightboxNextBtn" aria-label="Foto berikutnya"
                        class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 flex h-11 w-11 items-center justify-center rounded-full bg-white/20 hover:bg-white/35 backdrop-blur-md text-white shadow-lg transition hover:scale-110 active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                @endif
            </div>

            {{-- Petunjuk Bawah --}}
            <div class="py-3 text-center text-xs text-gray-400">
                Klik gambar atau gulir mouse untuk Zoom In/Out &bull; Tekan <kbd class="px-1.5 py-0.5 bg-white/10 rounded text-gray-200">Esc</kbd> atau tombol <strong class="text-white">X</strong> untuk menutup
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const galleryData = @json($galleryPhotos->values());
            const track = document.getElementById('carouselTrack');
            const counter = document.getElementById('carouselCounter');
            const prevBtn = document.getElementById('prevPhotoBtn');
            const nextBtn = document.getElementById('nextPhotoBtn');
            const thumbs = document.querySelectorAll('.carousel-thumb');
            const dots = document.querySelectorAll('.carousel-dot');
            const carousel = document.getElementById('roomCarousel');

            if (!track || !carousel || galleryData.length === 0) return;

            const totalSlides = galleryData.length;
            let currentIndex = 0;
            let touchStartX = 0;

            function goToSlide(index) {
                currentIndex = (index + totalSlides) % totalSlides;
                track.style.transform = `translateX(-${currentIndex * 100}%)`;

                if (counter) {
                    counter.textContent = `${currentIndex + 1} / ${totalSlides}`;
                }

                thumbs.forEach((thumb, i) => {
                    if (i === currentIndex) {
                        thumb.classList.add('border-blue-600', 'ring-2', 'ring-blue-200');
                        thumb.classList.remove('border-transparent', 'opacity-70');
                    } else {
                        thumb.classList.remove('border-blue-600', 'ring-2', 'ring-blue-200');
                        thumb.classList.add('border-transparent', 'opacity-70');
                    }
                });

                dots.forEach((dot, i) => {
                    if (i === currentIndex) {
                        dot.classList.add('w-5', 'bg-white');
                        dot.classList.remove('w-2', 'bg-white/50');
                    } else {
                        dot.classList.remove('w-5', 'bg-white');
                        dot.classList.add('w-2', 'bg-white/50');
                    }
                });
            }

            if (prevBtn) prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
            if (nextBtn) nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));

            thumbs.forEach((thumb) => {
                thumb.addEventListener('click', () => {
                    goToSlide(parseInt(thumb.getAttribute('data-slide') || '0', 10));
                });
            });

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    goToSlide(parseInt(dot.getAttribute('data-slide') || '0', 10));
                });
            });

            // Dukungan geser layar sentuh (mobile swipe)
            carousel.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            carousel.addEventListener('touchend', (e) => {
                const diff = touchStartX - e.changedTouches[0].screenX;
                if (Math.abs(diff) > 40) {
                    goToSlide(diff > 0 ? currentIndex + 1 : currentIndex - 1);
                }
            }, { passive: true });

            // =================================================================
            // LOGIKA LIGHTBOX FULLSCREEN & ZOOM IN / ZOOM OUT
            // =================================================================
            const lightbox = document.getElementById('photoLightbox');
            const lightboxStage = document.getElementById('lightboxStage');
            const lightboxImage = document.getElementById('lightboxImage');
            const lightboxCounter = document.getElementById('lightboxCounter');
            const lightboxLabel = document.getElementById('lightboxLabel');
            const closeLightboxBtn = document.getElementById('closeLightboxBtn');
            const lightboxPrevBtn = document.getElementById('lightboxPrevBtn');
            const lightboxNextBtn = document.getElementById('lightboxNextBtn');
            const zoomInBtn = document.getElementById('zoomInBtn');
            const zoomOutBtn = document.getElementById('zoomOutBtn');
            const zoomResetBtn = document.getElementById('zoomResetBtn');

            let scale = 1;
            let panX = 0;
            let panY = 0;
            let isDragging = false;
            let dragStartX = 0;
            let dragStartY = 0;
            let hasMovedDuringDrag = false;

            function applyTransform() {
                if (!lightboxImage) return;
                if (scale <= 1) {
                    scale = 1;
                    panX = 0;
                    panY = 0;
                    lightboxImage.classList.remove('cursor-grab', 'cursor-grabbing', 'cursor-zoom-out');
                    lightboxImage.classList.add('cursor-zoom-in');
                } else {
                    lightboxImage.classList.remove('cursor-zoom-in');
                    lightboxImage.classList.add(isDragging ? 'cursor-grabbing' : 'cursor-grab');
                }

                lightboxImage.style.transform = `translate(${panX}px, ${panY}px) scale(${scale})`;
                if (zoomResetBtn) {
                    zoomResetBtn.textContent = `${Math.round(scale * 100)}%`;
                }
            }

            function resetZoom() {
                scale = 1;
                panX = 0;
                panY = 0;
                applyTransform();
            }

            function renderLightboxSlide(index) {
                goToSlide(index);
                resetZoom();
                const current = galleryData[currentIndex];
                if (!current || !lightboxImage) return;

                lightboxImage.src = current.url;
                lightboxImage.alt = current.label;
                if (lightboxCounter) {
                    lightboxCounter.textContent = `${currentIndex + 1} / ${totalSlides}`;
                }
                if (lightboxLabel) {
                    lightboxLabel.textContent = current.label;
                }
            }

            function openLightbox(index) {
                if (!lightbox) return;
                renderLightboxSlide(index);
                lightbox.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeLightbox() {
                if (!lightbox) return;
                lightbox.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                resetZoom();
            }

            document.querySelectorAll('[data-open-lightbox]').forEach((el) => {
                el.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const idx = parseInt(el.getAttribute('data-open-lightbox') || '0', 10);
                    openLightbox(idx);
                });
            });

            closeLightboxBtn?.addEventListener('click', closeLightbox);

            // Tutup jika klik area gelap di luar gambar
            lightboxStage?.addEventListener('click', (e) => {
                if (e.target === lightboxStage) {
                    closeLightbox();
                }
            });

            lightboxPrevBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                renderLightboxSlide(currentIndex - 1);
            });

            lightboxNextBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                renderLightboxSlide(currentIndex + 1);
            });

            zoomInBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                scale = Math.min(3, +(scale + 0.5).toFixed(2));
                applyTransform();
            });

            zoomOutBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                scale = Math.max(1, +(scale - 0.5).toFixed(2));
                applyTransform();
            });

            zoomResetBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                resetZoom();
            });

            // Klik langsung pada gambar di mode layar penuh untuk toggle zoom 1x <-> 2x
            lightboxImage?.addEventListener('click', (e) => {
                e.stopPropagation();
                if (hasMovedDuringDrag) {
                    hasMovedDuringDrag = false;
                    return;
                }
                scale = scale > 1 ? 1 : 2;
                panX = 0;
                panY = 0;
                applyTransform();
            });

            // Scroll roda mouse untuk zoom halus
            lightboxStage?.addEventListener('wheel', (e) => {
                e.preventDefault();
                const delta = e.deltaY < 0 ? 0.25 : -0.25;
                scale = Math.min(3, Math.max(1, +(scale + delta).toFixed(2)));
                applyTransform();
            }, { passive: false });

            // Geser gambar (pan) saat posisi sedang di-zoom
            lightboxImage?.addEventListener('mousedown', (e) => {
                if (scale <= 1) return;
                isDragging = true;
                hasMovedDuringDrag = false;
                dragStartX = e.clientX - panX;
                dragStartY = e.clientY - panY;
                applyTransform();
            });

            window.addEventListener('mousemove', (e) => {
                if (!isDragging || scale <= 1) return;
                hasMovedDuringDrag = true;
                panX = e.clientX - dragStartX;
                panY = e.clientY - dragStartY;
                applyTransform();
            });

            window.addEventListener('mouseup', () => {
                if (!isDragging) return;
                isDragging = false;
                applyTransform();
            });

            // Navigasi Keyboard (Panah Kiri/Kanan & Esc untuk Close)
            document.addEventListener('keydown', (e) => {
                const isOpen = lightbox && !lightbox.classList.contains('hidden');

                if (e.key === 'Escape' && isOpen) {
                    closeLightbox();
                    return;
                }

                if (e.key === 'ArrowLeft') {
                    isOpen ? renderLightboxSlide(currentIndex - 1) : goToSlide(currentIndex - 1);
                }

                if (e.key === 'ArrowRight') {
                    isOpen ? renderLightboxSlide(currentIndex + 1) : goToSlide(currentIndex + 1);
                }
            });
        });
    </script>
@endsection
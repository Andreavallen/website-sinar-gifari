@extends('layouts.app')

@section('title', 'Beranda - CV. Sinar Gifari')

@section('content')
    <!-- Main Slider / Banner -->
    <section class="relative bg-white pt-6 md:pt-8 mb-8">
        <div class="max-w-7xl mx-auto px-4">
            @php
                $renderSlides = isset($heroSlides) && $heroSlides->count() > 0
                    ? $heroSlides
                    : collect([
                        (object) [
                            'title' => 'Dapatkan Produk Terlengkap!',
                            'subtitle' => '🎁 SPECIAL OFFER',
                            'description' => 'Diskon hingga 50% untuk semua kategori produk pilihan',
                            'cta_label' => 'Belanja Sekarang',
                            'cta_url' => route('products.index'),
                            'image_url' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1600&q=80',
                        ],
                        (object) [
                            'title' => 'Lengkapi Kebutuhan ATK',
                            'subtitle' => '📦 Ready Stock',
                            'description' => 'Pensil, buku tulis, hingga perlengkapan kantor dengan harga spesial.',
                            'cta_label' => 'Lihat ATK',
                            'cta_url' => route('categories.show', 'peralatan-atk'),
                            'image_url' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80',
                        ],
                        (object) [
                            'title' => 'Elektronik Belajar Hemat',
                            'subtitle' => '⚡ Teknologi untuk Belajar',
                            'description' => 'Lampu belajar, kalkulator, hingga gadget pendukung aktivitas sekolah.',
                            'cta_label' => 'Lihat Elektronik',
                            'cta_url' => route('categories.show', 'elektronik'),
                            'image_url' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&q=80',
                        ],
                    ]);
            @endphp

            <div id="heroSlider" class="group relative rounded-2xl overflow-hidden shadow-xl min-h-[360px] md:min-h-[440px] bg-gradient-to-r from-green-400 via-green-300 to-green-200">
                @foreach ($renderSlides as $slideIndex => $slide)
                    <div data-hero-slide class="absolute inset-0 transition duration-700 ease-in-out @if ($slideIndex === 0) opacity-100 translate-x-0 @else opacity-0 -translate-x-6 pointer-events-none @endif">
                        @if (!empty($slide->image_url))
                            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="absolute inset-0 w-full h-full object-cover">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-black/30 to-transparent"></div>

                        <div class="relative h-full flex items-center">
                            <div class="w-full md:w-2/3 lg:w-1/2 px-6 md:px-10 lg:px-14 py-10 text-white space-y-4">
                                @if (!empty($slide->subtitle))
                                    <p class="text-sm font-semibold uppercase tracking-wide text-green-100">{{ $slide->subtitle }}</p>
                                @endif
                                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold leading-tight drop-shadow">{{ $slide->title }}</h1>
                                @if (!empty($slide->description))
                                    <p class="text-base md:text-lg text-green-50">{{ $slide->description }}</p>
                                @endif
                                @if (!empty($slide->cta_label) && !empty($slide->cta_url))
                                    <a href="{{ $slide->cta_url }}"
                                        class="inline-flex items-center gap-2 bg-white text-green-700 px-6 py-3 rounded-lg font-semibold shadow hover:bg-gray-100 transition">
                                        {{ $slide->cta_label }}
                                        <span aria-hidden="true">→</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Navigation Arrows -->
                <button type="button" data-hero-prev
                    class="hidden md:flex absolute top-1/2 -translate-y-1/2 left-4 w-10 h-10 rounded-full bg-white/80 text-gray-800 items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition focus:outline-none">
                    <span class="text-lg font-bold">&lt;</span>
                </button>
                <button type="button" data-hero-next
                    class="hidden md:flex absolute top-1/2 -translate-y-1/2 right-4 w-10 h-10 rounded-full bg-white/80 text-gray-800 items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition focus:outline-none">
                    <span class="text-lg font-bold">&gt;</span>
                </button>

                <!-- Slider Dots -->
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                    @foreach ($renderSlides as $slideIndex => $slide)
                        <button type="button" data-hero-dot="{{ $slideIndex }}"
                            class="w-2.5 h-2.5 rounded-full bg-white/70 transition border border-white/60 @if ($slideIndex === 0) w-6 bg-white @endif"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Icon Grid - Gramedia Style -->
    <section class="py-8 bg-white mb-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-4 md:grid-cols-8 gap-4">
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="flex flex-col items-center gap-3 hover:transform hover:scale-105 transition group">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-gray-200 transition shadow-sm overflow-hidden">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="object-cover w-full h-full">
                            @else
                                <span class="text-4xl">📁</span>
                            @endif
                        </div>
                        <p class="text-xs text-center font-medium text-gray-700">{{ $category->name }}</p>
                    </a>
                @endforeach
                <a href="{{ route('categories.index') }}" class="flex flex-col items-center gap-3 hover:transform hover:scale-105 transition group">
                    <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-gray-200 transition shadow-sm">
                        <span class="text-3xl">⋯</span>
                    </div>
                    <p class="text-xs text-center font-medium text-gray-700">Lainnya</p>
                </a>
                <div class="hidden md:flex flex-col items-center gap-3"></div>
                <!-- <div class="hidden md:flex flex-col items-center gap-3"></div> -->
            </div>
        </div>
    </section>

    <!-- Popular Categories Section -->
    <section class="py-8 bg-gray-50 mb-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Category Card 1 -->
                <a href="{{ route('categories.show', 'buku-paket') }}" class="relative h-48 rounded-lg overflow-hidden shadow-md hover:shadow-xl transition group">
                    <div class="absolute inset-0 bg-gradient-to-br from-pink-300 to-pink-500 opacity-90 group-hover:opacity-100 transition"></div>
                    <div class="relative h-full flex flex-col justify-end p-6 text-white">
                        <h3 class="text-2xl font-bold">Buku Paket</h3>
                        <p class="text-pink-100">12 Produk</p>
                    </div>
                </a>

                <!-- Category Card 2 -->
                <a href="{{ route('categories.show', 'buku-lks') }}" class="relative h-48 rounded-lg overflow-hidden shadow-md hover:shadow-xl transition group">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-300 to-yellow-500 opacity-90 group-hover:opacity-100 transition"></div>
                    <div class="relative h-full flex flex-col justify-end p-6 text-white">
                        <h3 class="text-2xl font-bold">Buku LKS</h3>
                        <p class="text-yellow-100">8 Produk</p>
                    </div>
                </a>

                <!-- Category Card 3 -->
                <a href="{{ route('categories.show', 'peralatan-atk') }}" class="relative h-48 rounded-lg overflow-hidden shadow-md hover:shadow-xl transition group">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-300 to-purple-500 opacity-90 group-hover:opacity-100 transition"></div>
                    <div class="relative h-full flex flex-col justify-end p-6 text-white">
                        <h3 class="text-2xl font-bold">Peralatan ATK</h3>
                        <p class="text-purple-100">10 Produk</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-8 bg-white mb-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Produk Terbaru</h2>
                    <p class="text-gray-600 text-sm">Koleksi produk terbaru pilihan untuk Anda</p>
                </div>
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Lihat Semua →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Special Offer Section -->
    <section class="py-8 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-lg mb-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center">
                <p class="text-sm font-bold text-blue-700 mb-2">✨ PENAWARAN SPESIAL</p>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Promo Member Baru!</h2>
                <p class="text-gray-700 mb-6">Daftar sekarang dan dapatkan diskon Rp 50.000 untuk pembelian pertama</p>
                <a href="{{ route('register') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-center mb-12">Mengapa Memilih Kami?</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-md transition">
                    <div class="text-5xl mb-3">✓</div>
                    <h3 class="font-bold text-gray-900 mb-2">Produk Berkualitas</h3>
                    <p class="text-gray-600 text-sm">Semua produk telah melalui seleksi ketat</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-md transition">
                    <div class="text-5xl mb-3">🚚</div>
                    <h3 class="font-bold text-gray-900 mb-2">Pengiriman Cepat</h3>
                    <p class="text-gray-600 text-sm">Pengiriman cepat ke seluruh Indonesia</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-md transition">
                    <div class="text-5xl mb-3">💰</div>
                    <h3 class="font-bold text-gray-900 mb-2">Harga Terjangkau</h3>
                    <p class="text-gray-600 text-sm">Harga kompetitif terbaik di kelasnya</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm text-center hover:shadow-md transition">
                    <div class="text-5xl mb-3">💬</div>
                    <h3 class="font-bold text-gray-900 mb-2">Layanan 24/7</h3>
                    <p class="text-gray-600 text-sm">Customer service siap membantu kapan saja</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const slider = document.getElementById('heroSlider');
            if (!slider) return;

            const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
            if (!slides.length) return;

            const dots = Array.from(slider.querySelectorAll('[data-hero-dot]'));
            const nextBtn = slider.querySelector('[data-hero-next]');
            const prevBtn = slider.querySelector('[data-hero-prev]');
            const intervalMs = 7000;
            let current = 0;
            let timer = null;

            const showSlide = (index) => {
                slides.forEach((slide, idx) => {
                    const isActive = idx === index;
                    slide.classList.toggle('opacity-100', isActive);
                    slide.classList.toggle('translate-x-0', isActive);
                    slide.classList.toggle('pointer-events-none', !isActive);
                    slide.classList.toggle('-translate-x-6', !isActive);
                });

                dots.forEach((dot, idx) => {
                    dot.classList.toggle('w-6', idx === index);
                    dot.classList.toggle('bg-white', idx === index);
                    dot.classList.toggle('bg-white/70', idx !== index);
                });

                current = index;
            };

            const nextSlide = () => showSlide((current + 1) % slides.length);
            const prevSlide = () => showSlide((current - 1 + slides.length) % slides.length);

            const restartTimer = () => {
                if (timer) clearInterval(timer);
                timer = setInterval(nextSlide, intervalMs);
            };

            dots.forEach((dot, idx) => {
                dot.addEventListener('click', () => {
                    showSlide(idx);
                    restartTimer();
                });
            });

            nextBtn?.addEventListener('click', () => {
                nextSlide();
                restartTimer();
            });

            prevBtn?.addEventListener('click', () => {
                prevSlide();
                restartTimer();
            });

            slider.addEventListener('mouseenter', () => timer && clearInterval(timer));
            slider.addEventListener('mouseleave', restartTimer);

            restartTimer();
        });
    </script>
@endsection

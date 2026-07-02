@extends('layouts.app')

@section('title', 'Galeri - Viyou Art Project')
@section('pageClass', 'page-gallery')

@section('content')
    <section class="hero-banner reveal">
        <div class="hero-overlay"></div>
        <div class="container hero-banner-inner text-center text-white">
            <span class="hero-label">Galeri ViYu Art Project</span>
            <h1>"Momen, Karya, dan Perjalanan Kreativitas Kami"</h1>
            <nav aria-label="breadcrumb" class="hero-breadcrumb mt-3">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Galeri</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-filters reveal">
        <div class="container text-center">
            <div class="filters d-flex justify-content-center gap-2 flex-wrap">
                <button class="filter-btn active" data-filter="all">Semua</button>
            </div>
        </div>
    </section>

    <section class="section section-gallery reveal">
        <div class="container">
            <div class="gallery-grid">
                @php
                    $items = [
                        ['title'=>'ViYu Art Project','cat'=>'event','img'=>asset('images/semua 1.jpeg')],
                        ['title'=>'Pentas Tari Tradisional','cat'=>'tari','img'=>asset('images/semua 2.jpeg')],
                        ['title'=>'Workshop Seni','cat'=>'event','img'=>asset('images/semua 3.jpeg')],
                        ['title'=>'Latihan Rutin','cat'=>'tari','img'=>asset('images/semua 4.jpeg')],
                        ['title'=>'Produksi Film','cat'=>'film','img'=>asset('images/semua 5.jpeg')],
                        ['title'=>'Pentas Teater','cat'=>'teater','img'=>asset('images/semua 6.jpeg')],
                        ['title'=>'Festival Budaya','cat'=>'event','img'=>asset('images/semua 7.jpeg')],
                    ];
                @endphp

                @foreach($items as $idx => $it)
                    <div class="gallery-card" data-category="{{ $it['cat'] }}" data-index="{{ $idx }}">
                        <div class="gallery-thumb" style="background-image:url('{{ $it['img'] }}')"></div>
                        <div class="gallery-hover">
                            <div class="gallery-title">{{ $it['title'] }}</div>
                            <div class="gallery-zoom"><i class="bi bi-search"></i></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
            </div>
        </div>
    </section>

    <!-- Lightbox overlay -->
    <div id="lightboxOverlay" class="lightbox-overlay" aria-hidden="true">
        <button class="lightbox-close">×</button>
        <button class="lightbox-prev">‹</button>
        <img class="lightbox-img" src="" alt="" />
        <button class="lightbox-next">›</button>
    </div>

    <!-- Video modal overlay -->
    <div id="videoOverlay" class="lightbox-overlay" aria-hidden="true">
        <button class="lightbox-close">×</button>
        <div class="video-frame-wrap"><iframe src="" frameborder="0" allowfullscreen></iframe></div>
    </div>

@endsection
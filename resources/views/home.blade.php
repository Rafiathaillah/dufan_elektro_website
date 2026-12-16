@extends('layouts.app')

@section('title', 'Toko Listrik & Elektronik di Pasar Besar Malang')

@section('content')

    {{-- 1. HERO: banner biru --}}
    <section class="hero-banner">
        <div class="hero-dots"></div>
        <div class="hero-ring"></div>
        <div class="container hero-banner-inner">
            <span class="hero-badge"><span class="dot"></span> Pusat Kebutuhan Elektronik &amp; Kelistrikan Terpercaya</span>
            <h1>Solusi Lengkap Kebutuhan Baterai &amp; Kelistrikan Anda</h1>
        </div>
    </section>

    {{-- 1. HERO: panel navy + foto --}}
    <section class="hero-split">
        <div class="hero-panel">
            <div class="hero-panel-inner">
                <div class="hero-meta">
                    <div class="icon-stack">
                        <span title="Baterai & Aki">@include('components.icon', ['name' => 'battery-charging'])</span>
                        <span title="Lampu & Pencahayaan">@include('components.icon', ['name' => 'lightbulb'])</span>
                        <span title="Kabel & Instalasi">@include('components.icon', ['name' => 'plug-zap'])</span>
                        <span title="Komponen & Alat Ukur">@include('components.icon', ['name' => 'cpu'])</span>
                    </div>
                    <span class="pill-dark"><strong>+1.000</strong> Varian Produk Ready</span>
                </div>

                <p class="hero-text">
                    Kami menyediakan beragam perlengkapan elektronik berkualitas tinggi—mulai dari berbagai jenis baterai rumah tangga dan industri,
                    lampu LED, kabel instalasi, sakelar, hingga komponen kelistrikan lengkap untuk kebutuhan harian maupun proyek Anda.
                </p>

                <div class="hero-actions">
                    <a href="#" class="btn btn-primary btn-large">
                        Lihat Produk
                        @include('components.icon', ['name' => 'arrow-right'])
                    </a>
                    <a href="#profil-perusahaan" class="btn btn-dark-outline">Tentang Toko Kami</a>
                </div>
            </div>
        </div>

        <div class="hero-photo">
            <img src="https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=1400&q=85" alt="Display pencahayaan modern dan perlengkapan kelistrikan">
            <div class="hero-photo-shade"></div>
            <div class="floating-card">
                <span class="floating-icon">@include('components.icon', ['name' => 'shield-check'])</span>
                <div>
                    <strong>Standar SNI &amp; Orisinal</strong>
                    <small>Baterai, kabel, lampu &amp; panel bergaransi resmi</small>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. PROFIL PERUSAHAAN --}}
    <section id="profil-perusahaan" class="profile">
        <div class="container">
            <div class="profile-head">
                <span class="section-label"><span class="square"></span> Profil Perusahaan</span>
                <h2>Mitra Terpercaya <span class="title-underline">Elektrikal</span></h2>
            </div>

            <div class="profile-grid">
                <div>
                    <div class="photo-with-badge">
                        <div class="photo photo-4-3">
                            <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1000&q=85" alt="Komponen elektronik dan peralatan kelistrikan">
                        </div>
                        <div class="experience-badge">
                            <strong>10+</strong>
                            <span>Tahun Pengalaman</span>
                        </div>
                    </div>

                    <div class="profile-stat">
                        <div class="stat-line">
                            <strong>1.000+</strong>
                            <span>Item Produk Tersedia</span>
                        </div>
                        <p>
                            Mulai dari baterai alkaline, lithium, koin, hingga kabel NYM/NYA, MCB, stop kontak, lampu LED,
                            dan aksesori instalasi listrik siap dipilih langsung di toko.
                        </p>
                    </div>
                </div>

                <div class="profile-right">
                    <div class="profile-text">
                        <p class="lead">
                            Berawal dari komitmen menghadirkan produk kelistrikan yang aman, awet, dan mudah dijangkau, Dufan Elektro hadir
                            sebagai toko elektronik pilihan utama bagi rumah tangga, teknisi, hingga pelaku usaha di Malang.
                        </p>
                        <p>
                            Kami memahami bahwa kualitas komponen listrik dan daya baterai sangat menentukan keamanan serta kelancaran aktivitas Anda.
                            Oleh karena itu, setiap produk yang kami pasarkan telah melalui kurasi ketat dari merek-merek terpercaya dengan
                            ketersediaan stok yang terjaga baik untuk pembelian eceran maupun grosir.
                        </p>
                    </div>

                    <div class="photo photo-16-10">
                        <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1000&q=85" alt="Teknisi dan instalasi panel listrik">
                    </div>
                </div>
            </div>

            <div class="advantages">
                @foreach ($advantages as $advantage)
                    <div class="advantage-card {{ $loop->first ? 'advantage-card-dark' : '' }}">
                        <div>
                            <h3><span class="square"></span> {{ $advantage['title'] }}</h3>
                            <p>{{ $advantage['description'] }}</p>
                        </div>
                        <div class="advantage-footer">
                            <span>{{ $advantage['label'] }}</span>
                            @include('components.icon', ['name' => $advantage['icon']])
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. CLOSING CTA --}}
    <section class="closing">
        <div class="closing-photo">
            <img src="https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?auto=format&fit=crop&w=1200&q=85" alt="Lampu filamen dan pencahayaan elektrikal">
            <div class="closing-photo-shade"></div>
        </div>
        <div class="closing-panel">
            <div class="closing-inner">
                <span class="closing-label"><span class="dot"></span> Siap Melayani Kebutuhan Anda</span>
                <h2>Lengkapi Kebutuhan Elektronik &amp; Listrik Anda Hari Ini!</h2>
                <p>
                    Jangan biarkan aktivitas Anda terhambat karena daya baterai habis atau komponen listrik bermasalah.
                    Temukan berbagai pilihan baterai, lampu, kabel, dan perlengkapan elektrikal terbaik di katalog produk kami sekarang.
                </p>
                <a href="#" class="btn btn-primary btn-large">
                    Jelajahi Katalog Produk
                    @include('components.icon', ['name' => 'arrow-up-right'])
                </a>
            </div>
        </div>
    </section>

@endsection

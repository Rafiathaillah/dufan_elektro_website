<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a href="{{ route('home') }}" class="brand brand-light">
                    <span class="brand-mark brand-mark-small">@include('components.icon', ['name' => 'zap'])</span>
                    <span class="brand-text">
                        <strong>DUFAN<span>ELEKTRO</span></strong>
                    </span>
                </a>

                <p>
                    Toko elektronik dan perlengkapan kelistrikan terlengkap. Menyediakan berbagai kebutuhan baterai, pencahayaan, kabel,
                    serta komponen listrik berkualitas untuk rumah maupun kebutuhan usaha Anda.
                </p>

                <ul class="footer-contact">
                    <li>@include('components.icon', ['name' => 'map-pin']) <span>{{ $store['address'] }}</span></li>
                    <li>@include('components.icon', ['name' => 'clock']) <span>{{ $store['hours'] }}</span></li>
                    <li>@include('components.icon', ['name' => 'phone']) <span>{{ $store['phone'] }}</span></li>
                </ul>
            </div>

            <div class="footer-nav">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="#">Product</a></li>
                    <li><a href="{{ route('home') }}#profil-perusahaan">Profil Perusahaan</a></li>
                </ul>
            </div>

            <div class="footer-form-col">
                <div class="stock-card">
                    <h4>Cek <span>Stok Produk</span> Sekarang</h4>
                    <p>Tanyakan ketersediaan tipe baterai atau perlengkapan listrik yang Anda cari.</p>
                    <form id="stock-form" action="https://wa.me/{{ $store['whatsapp'] }}" method="GET" target="_blank">
                        <input type="text" id="stock-name" placeholder="Nama Anda" required>
                        <input type="text" id="stock-product" placeholder="Produk yang dicari (misal: Baterai CR2032)" required>
                        <input type="hidden" name="text" id="stock-text">
                        <button type="submit" class="btn btn-primary btn-block">Kirim Pertanyaan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Dufan Elektro. Hak Cipta Dilindungi.</p>
            <div class="footer-social">
                <a href="#" aria-label="Instagram">@include('components.icon', ['name' => 'instagram'])</a>
                <a href="https://wa.me/{{ $store['whatsapp'] }}" target="_blank" aria-label="WhatsApp">@include('components.icon', ['name' => 'message-circle'])</a>
            </div>
        </div>
    </div>
</footer>

<script>
    document.getElementById('stock-form').addEventListener('submit', function () {
        const name = document.getElementById('stock-name').value;
        const product = document.getElementById('stock-product').value;
        document.getElementById('stock-text').value = 'Halo Dufan Elektro, saya ' + name + '. Apakah ' + product + ' tersedia?';
    });
</script>

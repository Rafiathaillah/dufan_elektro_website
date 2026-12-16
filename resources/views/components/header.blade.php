<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">@include('components.icon', ['name' => 'zap'])</span>
            <span class="brand-text">
                <strong>DUFAN<span>ELEKTRO</span></strong>
                <small>Toko Listrik &amp; Elektronik</small>
            </span>
        </a>

        <nav class="main-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="#">Product</a>
        </nav>
    </div>
</header>

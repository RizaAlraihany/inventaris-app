<div class="sidebar bg-white position-fixed">
    <div class="position-sticky pt-3">
        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Menu Utama</span>
        </h6>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-light' : '' }}"
                    href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('inventaris.*') ? 'active bg-light' : '' }}"
                    href="{{ route('inventaris.index') }}">
                    <i class="fas fa-boxes me-2"></i>
                    Inventaris
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active bg-light' : '' }}"
                    href="{{ route('pelanggan.index') }}">
                    <i class="fas fa-users me-2"></i>
                    Pelanggan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('transaksi.*') ? 'active bg-light' : '' }}"
                    href="{{ route('transaksi.index') }}">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Transaksi
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Laporan</span>
        </h6>

        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('transaksi.laporan') }}">
                    <i class="fas fa-chart-bar me-2"></i>
                    Laporan Penjualan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('inventaris.stok.rendah') }}">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Stok Rendah
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
  
</style>

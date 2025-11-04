<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    {{-- DIUBAH: Kelas 'collapse' dan 'navbar-collapse' dipindahkan dari sini --}}
    <div class="container-fluid">
        <h1 class="navbar-brand">
            <i class="fas fa-warehouse me-2"></i>
            Sistem Inventaris
        </h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <ul class="navbar-nav">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-user me-1"></i>
                    Admin
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog me-1"></i> Profile</a>
                    </li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-1"></i> Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

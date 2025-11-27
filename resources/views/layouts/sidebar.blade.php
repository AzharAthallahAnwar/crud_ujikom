<div class="nav-left-sidebar sidebar-dark">
            <div class="menu-list">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <a class="d-xl-none d-lg-none" href="#">Dashboard</a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav flex-column">
                            <li class="nav-divider">
                                Menu
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link active" href="{{ route('dashboard') }}"  aria-expanded="false" data-target="#submenu-1" aria-controls="submenu-1"><i class="fa fa-fw fa-user-circle"></i>Dashboard <span class="badge badge-success">6</span></a>
                            </li>

                            <li class="nav-divider">
                                Features
                            </li>


                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.index') }}"  aria-expanded="false" data-target="#submenu-6" aria-controls="submenu-6"><i class="fas fa-user"></i> Tabel kasir </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('member.index') }}"  aria-expanded="false" data-target="#submenu-6" aria-controls="submenu-6"><i class="fas fa-id-card"></i> Tabel member </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('barang.index') }}"  aria-expanded="false" data-target="#submenu-6" aria-controls="submenu-6"><i class="fas fa-box"></i> Tabel barang </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('penjualan.index') }}"  aria-expanded="false" data-target="#submenu-6" aria-controls="submenu-6"><i class="fas fa-shopping-cart"></i> Tabel penjualan </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('detailpenjualan.index') }}"  aria-expanded="false" data-target="#submenu-6" aria-controls="submenu-6"><i class="fas fa-list-ul"></i> Tabel Detail penjualan </a>
                            </li>

                            <li class="nav-item">
                                <a target="_blank" class="nav-link" href="{{ route('laporan.index') }}"  aria-expanded="false" data-target="#submenu-6" aria-controls="submenu-6"><i class="fas fa-chart-line" ></i> Cetak laporan penjualan </a>
                            </li>


                        </ul>
                    </div>
                </nav>
            </div>
        </div>

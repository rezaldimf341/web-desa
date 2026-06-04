<!-- Di bagian KEUANGAN, tambahkan menu APBDes -->
<li class="nav-item">
    <a href="{{ route('admin.apbdes.index') }}" 
       class="nav-link {{ request()->routeIs('admin.apbdes.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-money-bill-wave"></i>
        <span>APBDes</span>
    </a>
</li>
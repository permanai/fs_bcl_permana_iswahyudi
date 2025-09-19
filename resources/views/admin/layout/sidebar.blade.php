<div id="sidebar-menu">
    <ul id="side-menu">
        <li class="menu-title">TOKO ABC</li>
        <li>
            <a href="{{ route('admin.dashboard') }}">
                <i data-feather="airplay"></i>
                <span> Dashboards </span>
            </a>
        </li>
        <li class="menu-title mt-2">Fitur</li>
        <li>
            <a href="{{ route('admin.armada') }}">
                <i data-feather="user-plus"></i>
                <span> Armada </span>
            </a>
        </li>
        <li>
            {{-- <a href="{{ route('admin.pengiriman') }}"> --}}
            <a href="">
                <i data-feather="user"></i>
                <span> Pengiriman </span>
            </a>
        </li>
</div>

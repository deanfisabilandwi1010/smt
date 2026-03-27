<ul class="main-menu" id="all-menu-items" role="menu" style="padding-bottom:20px;">
    <li class="menu-title" role="presentation" data-lang="hr-title-applications">
        <span class="menu-title-text">Main</span>
    </li>
    <li class="slide">
        <a href="{{ route('dashboard') }}" class="side-menu__item {{ request()->is('dashboard') ? 'active' : '' }}" role="menuitem" title="Dashboard">
            <span class="side_menu_icon"><i class="ri-dashboard-3-line"></i></span>
            <span class="side-menu__label">Dashboard</span>
        </a>
    </li>

    <li class="menu-title" role="presentation" data-lang="hr-title-tables">
        <span class="menu-title-text">Menu APP</span>
    </li>
    <li class="slide">
        <a href="{{ route('datasmt.index') }}" class="side-menu__item {{ request()->is('datasmt') ? 'active' : '' }}" role="menuitem" title="Rincian Sertifikat">
            <span class="side_menu_icon"><i class="ri-contract-line"></i></span>
            <span class="side-menu__label">Data SMT</span>
        </a>
    </li>
    <li class="slide">
        <a href="{{ route('jenissmt.index') }}" class="side-menu__item {{ request()->is('jenissmt') ? 'active' : '' }}" role="menuitem" title="Pengajuan Sertifikasi">
            <span class="side_menu_icon"><i class="ri-file-4-line"></i></span>
            <span class="side-menu__label">Jenis SMT</span>
        </a>
    </li>
    <li class="slide">
        <a href="{{ route('subjenis.index') }}" class="side-menu__item {{ request()->is('subjenis') ? 'active' : '' }}" role="menuitem" title="Pengajuan Sertifikasi">
            <span class="side_menu_icon"><i class="ri-file-4-line"></i></span>
            <span class="side-menu__label">Sub Jenis SMT</span>
        </a>
    </li>
    <li class="slide">
        <a href="{{ route('kodesmt.index') }}" class="side-menu__item {{ request()->is('kodesmt') ? 'active' : '' }}" role="menuitem" title="Pengajuan Sertifikasi">
            <span class="side_menu_icon"><i class="ri-file-4-line"></i></span>
            <span class="side-menu__label">Kode SMT</span>
        </a>
    </li>

    @auth
    @if(Auth::user()->role == "superadmin")
    <li class="menu-title" role="presentation" data-lang="hr-title-tables">
        <span class="menu-title-text">Admin</span>
    </li>
    <li class="slide">
        <a href="{{ route('datauserm') }}" class="side-menu__item {{ request()->is('datauserm') ? 'active' : '' }}" role="menuitem" title="Data Pengguna">
            <span class="side_menu_icon"><i class="ri-user-settings-line"></i></span>
            <span class="side-menu__label">Data Pengguna</span>
        </a>
    </li>
    @endif
    @endauth

</ul>
<style>
/* Hide text elements when sidebar is collapsed */
.sidebar-collapsed .side-menu__label,
.sidebar-collapsed .side-menu__angle,
.sidebar-collapsed .menu-title-text,
.sidebar-collapsed .submenu-text {
    display: none;
}

/* Show only icons when collapsed */
.sidebar-collapsed .side_menu_icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
}

/* Adjust menu item spacing when collapsed - REDUCED PADDING */
.sidebar-collapsed .side-menu__item {
    justify-content: center;
    padding: 0.35rem 0.5rem !important; /* Reduced from 0.75rem */
    margin-bottom: 0.15rem; /* Add small margin between items */
}

/* Reduce padding for menu titles when collapsed */
.sidebar-collapsed .menu-title {
    padding: 0.25rem 0 !important;
    margin: 0.25rem 0 !important;
}

/* Hide submenu when collapsed */
.sidebar-collapsed .slide-menu {
    display: none !important;
}

/* Tooltip on hover when collapsed */
.sidebar-collapsed .side-menu__item {
    position: relative;
}

.sidebar-collapsed .side-menu__item:hover::after {
    content: attr(title);
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    background: #333;
    color: #fff;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    white-space: nowrap;
    margin-left: 0.5rem;
    z-index: 1000;
    font-size: 0.875rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

/* Add small arrow to tooltip */
.sidebar-collapsed .side-menu__item:hover::before {
    content: '';
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    width: 0;
    height: 0;
    border-top: 6px solid transparent;
    border-bottom: 6px solid transparent;
    border-right: 6px solid #333;
    margin-left: 0.25rem;
    z-index: 1001;
}

/* Default padding for normal and submenu items */
.side-menu__item,
.slide-menu li a {
    padding: 3px 10px !important;
}

/* Optional: Make icons slightly smaller in collapsed mode for tighter spacing */
.sidebar-collapsed .side_menu_icon i {
    font-size: 1.1rem; /* Adjust as needed */
}

/* Optional: Reduce overall sidebar width when collapsed */
.sidebar-collapsed {
    width: 60px !important; /* Adjust as needed */
}    
</style>

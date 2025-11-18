<!-- Header -->
<header class="header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-3">
            <a href="{{ route('home') }}" class="logo">
                <i class="fas fa-hat-chef"></i>
                <span class="d-none d-sm-inline">BagiBagiResep</span>
            </a>

            <nav class="d-none d-md-flex gap-2">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" id="nav-home">Home</a>
                <a href="{{ route('home') }}#trending" class="nav-link" id="nav-trending">Trending</a>
                <a href="{{ route('favorite') }}" class="nav-link {{ request()->routeIs('favorite') ? 'active' : '' }}" id="nav-favorite">Favorite</a>
                <a href="{{ route('category') }}" class="nav-link {{ request()->routeIs('category') ? 'active' : '' }}" id="nav-kategori">Kategori</a>
            </nav>

            <div class="d-flex align-items-center gap-3">
                @auth
                    <div class="profile-dropdown">
                        <button class="profile-btn" id="profileBtn">
                            <i class="fas fa-user fa-lg" style="color: var(--primary)"></i>
                            <span class="d-none d-sm-inline ms-2">{{ auth()->user()->name }}</span>
                        </button>
                        <div class="dropdown-menu-custom" id="profileDropdown">
                            <a href="{{ route('favorite') }}"><i class="fas fa-heart"></i> Favorit</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-cog"></i> Admin</a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" style="background: none; border: none; width: 100%; text-align: left; padding: 0.5rem 1rem; color: inherit; cursor: pointer;">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-sign-in-alt"></i> <span class="d-none d-sm-inline">Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-user-plus"></i> <span class="d-none d-sm-inline">Daftar</span>
                        </a>
                    </div>
                @endauth

                <!-- Mobile Menu Button -->
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Sidebar -->
<div class="mobile-overlay" id="mobileOverlay"></div>
<div class="mobile-sidebar" id="mobileSidebar">
    <div class="mobile-sidebar-header">
        <div class="logo">
            <i class="fas fa-hat-chef"></i>
            <span>BagiBagiResep</span>
        </div>
        <button class="mobile-sidebar-close" id="mobileSidebarClose">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <nav class="mobile-sidebar-nav">
        <a href="{{ route('home') }}" id="mobile-nav-home">Home</a>
        <a href="{{ route('home') }}#trending" id="mobile-nav-trending">Trending</a>
        @auth
            <a href="{{ route('favorite') }}" id="mobile-nav-favorite">Favorite</a>
        @else
            <a href="{{ route('login') }}" id="mobile-nav-favorite">Favorite</a>
        @endauth
        <a href="{{ route('category') }}" id="mobile-nav-kategori">Kategori</a>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" style="background: none; border: none; width: 100%; text-align: left; padding: 0.75rem 1rem; color: inherit; cursor: pointer; font-size: 1rem;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
</div>


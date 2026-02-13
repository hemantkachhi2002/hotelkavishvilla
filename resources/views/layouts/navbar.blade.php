<style>
    /* ===== Reset and base styles ===== */
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* ===== Header Container ===== */
    .header-container {
        background-color: #121212;
        /* Dark background */
        color: white;
    }

    /* ===== Top Info Bar (email, phone, socials) - Desktop only ===== */
    .top-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #f8f9fa;
        color: #212529;
        padding: 8px 40px;
        font-size: 0.9rem;
    }

    .top-info .contact-info>div {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-right: 24px;
    }

    .top-info .contact-info i {
        color: #0d6efd;
    }

    .top-info .social-links a {
        margin-left: 18px;
        color: #212529;
        transition: color 0.3s ease;
        font-size: 1.1rem;
        text-decoration: none;
    }

    .top-info .social-links a:hover {
        color: #0d6efd;
    }

    /* Hide top info bar on mobile */
    @media (max-width: 991.98px) {
        .top-info {
            display: none;
        }
    }

    /* ===== Main Navbar ===== */
    .navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 40px;
        background-color: #121212;
        position: relative;
        z-index: 10;
    }

    /* Logo + Hotel name container */
    .brand {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    /* Logo image */
    .brand img {
        max-height: 60px;
        width: auto;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .brand img:hover {
        transform: scale(1.05);
    }

    /* Hotel name text */
    .brand .hotel-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: #0d6efd;
        letter-spacing: 2px;
        text-transform: uppercase;
        user-select: none;
        white-space: nowrap;
    }

    /* Navbar links */
    .nav-links {
        display: flex;
        gap: 30px;
    }

    .nav-links a {
        color: white;
        text-decoration: none;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 1rem;
        padding: 6px 0;
        border-bottom: 2px solid transparent;
        transition: border-color 0.3s ease, color 0.3s ease;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: #0d6efd;
        border-bottom-color: #0d6efd;
    }

    /* Mobile toggler */
    .navbar-toggler {
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        color: white;
        cursor: pointer;
    }

    /* Mobile menu (hidden by default) */
    .mobile-menu {
        display: none;
        flex-direction: column;
        background-color: #121212;
        padding: 10px 40px;
    }

    .mobile-menu a {
        padding: 12px 0;
        border-bottom: 1px solid #333;
        color: white;
        text-decoration: none;
        font-weight: 600;
        text-transform: uppercase;
    }

    .mobile-menu a:last-child {
        border-bottom: none;
    }

    /* Responsive */

    @media (max-width: 991.98px) {
        .navbar {
            padding: 12px 20px;
        }

        .brand img {
            max-height: 50px;
        }

        .brand .hotel-name {
            font-size: 1.4rem;
        }

        .nav-links {
            display: none;
        }

        .navbar-toggler {
            display: block;
        }

        .mobile-menu.show {
            display: flex;
        }
    }
</style>
<nav class="navbar navbar-expand-lg bg-light">
    <div class="container">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">About As</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Rooms</a>
                </li>
                @guest()
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                            href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}"
                            href="{{ route('register') }}">Register</a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">My Bookings</a></li>
                            <li><a class="dropdown-item" href="#">My Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="post" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-link dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
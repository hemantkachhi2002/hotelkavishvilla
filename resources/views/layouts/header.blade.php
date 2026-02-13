<style>
    /* Reset */
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Top Info Bar */
    .top-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #f8f9fa;
        color: #212529;
        padding: 8px 40px;
        font-size: 0.9rem;
    }

    .top-info i {
        color: #0d6efd;
        margin-right: 6px;
    }

    .top-info .social-links a {
        margin-left: 18px;
        color: #212529;
        transition: 0.3s ease;
        text-decoration: none;
        font-size: 1rem;
    }

    .top-info .social-links a:hover {
        color: #0d6efd;
    }

    @media (max-width: 992px) {
        .top-info {
            display: none;
        }
    }

    /* NAVBAR */
    .navbar {
        background: #121212 !important;
        padding: 15px 40px;
        position: relative;
        z-index: 9999;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }

    .brand img {
        max-height: 60px;
    }

    .hotel-name {
        color: #0d6efd;
        font-size: 1.7rem;
        font-family: "Playfair Display", serif;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    /* DESKTOP NAV LINKS */
    .nav-links {
        display: flex;
        align-items: center;
        gap: 30px;
        margin-left: auto;
    }

    .nav-links a {
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        padding: 8px 0;
        text-transform: uppercase;
        border-bottom: 2px solid transparent;
        transition: 0.3s ease;
    }

    .nav-links a:hover,
    .nav-links a.active {
        border-bottom: 2px solid #0d6efd;
        color: #0d6efd;
    }

    /* DROPDOWN (FIXED) */
    .dropdown-menu {
        margin-top: 10px;
        background: #ffffff;
        border-radius: 8px;
        padding: 5px 0;
        min-width: 160px;
        box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.18);
        animation: fadeIn 0.25s ease-in-out;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(5px);}
        to {opacity: 1; transform: translateY(0);}
    }

    .dropdown-item {
        padding: 10px 18px;
        color: #000 !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    .dropdown-item:hover {
        background: #f0f4ff !important;
        border-left: 4px solid #0d6efd;
        padding-left: 14px;
    }

    /* MOBILE MENU */
    .navbar-toggler {
        color: #fff;
        font-size: 1.5rem;
        display: none;
        background: none;
        border: none;
    }

    .mobile-menu {
        display: none;
        flex-direction: column;
        background: #121212;
        padding: 10px 30px;
    }

    .mobile-menu a {
        color: #fff;
        padding: 10px 0;
        border-bottom: 1px solid #333;
        font-weight: 600;
        text-transform: uppercase;
        text-decoration: none;
    }

    @media (max-width: 992px) {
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


<!-- ===== HEADER START ===== -->
<header>

    <!-- Top Info Bar -->
    <div class="top-info">
        <div style="display:flex; gap:20px;">
            <div><i class="fa fa-envelope"></i> hotelkavishvilla@gmail.com</div>
            <div><i class="fa fa-phone-alt"></i> +91 6265071588</div>
        </div>

        <div class="social-links">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="brand">
            <img src="http://localhost/hotelManagement-master/public/img/Screenshot_2025-10-28_135827-removebg-preview.png">
            <span class="hotel-name">Hotel Kavish Villa</span>
        </a>

        <!-- MOBILE TOGGLER -->
        <button class="navbar-toggler"><i class="fas fa-bars"></i></button>

        <!-- DESKTOP NAVIGATION -->
        <div class="nav-links">

            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">HOME</a>
            <a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.index') ? 'active' : '' }}">ROOMS</a>

            @guest

                <a href="{{ route('login') }}">LOGIN</a>
                <a href="{{ route('register') }}">REGISTER</a>

            @else

                <!-- DROPDOWN -->
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle text-white" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </a>

                    <div class="dropdown-menu">
                        <a href="{{ route('orders.index') }}" class="dropdown-item">MY BOOKINGS</a>
                        <a href="{{ route('profile') }}" class="dropdown-item">MY PROFILE</a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item">LOGOUT</button>
                        </form>
                    </div>
                </div>

                <!-- ADMIN PAGE -->
                @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.index') }}">ADMIN PAGE</a>
                @endif

            @endguest
        </div>

    </nav>

    <!-- MOBILE MENU -->
    <div class="mobile-menu">
        <a href="{{ route('home') }}">HOME</a>
        <a href="{{ route('rooms.index') }}">ROOMS</a>

        @guest
            <a href="{{ route('login') }}">LOGIN</a>
            <a href="{{ route('register') }}">REGISTER</a>
        @else
            <a href="{{ route('orders.index') }}">MY BOOKINGS</a>
            <a href="{{ route('profile') }}">MY PROFILE</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-link text-white p-0">LOGOUT</button>
            </form>

            @if(Auth::user()->is_admin)
                <a href="{{ route('admin.index') }}">ADMIN PAGE</a>
            @endif
        @endguest
    </div>

</header>
<script>
document.querySelector('.navbar-toggler').addEventListener('click', function() {
    document.querySelector('.mobile-menu').classList.toggle('show');
});
</script>

<style>
    /* Fullscreen carousel */
    .carousel-item img {
        width: 100%;
        height: 100vh;
        object-fit: cover;
    }

    .carousel-caption {
        background: rgba(0, 0, 0, 0.55);
        border-radius: 10px;
        padding: 30px;
    }

    h1, h6 {
        text-shadow: 2px 2px 6px rgba(0,0,0,0.6);
    }

    .btn-primary {
        background-color: #ffb606;
        border-color: #ffb606;
    }

    .btn-primary:hover {
        background-color: #e0a800;
        border-color: #d39e00;
    }
</style>

<div class="container-fluid p-0 mb-5">

    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">

            <!-- Slide 1 – Indian lobby -->
            <div class="carousel-item active">
                <img src="{{ asset('img/796112994 (1).jpg') }}"
                     class="d-block w-100" alt="Indian Hotel Lobby">

                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width:700px;">
                        <h6 class="section-title text-white text-uppercase mb-3">Welcome</h6>
                        <h1 class="display-3 text-white mb-4">Hotel Kavish Villa</h1>
                        <a href="{{ route('rooms.index') }}" class="btn btn-primary py-md-3 px-md-5 me-3">Book A Room</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 – Indian bedroom -->
            <div class="carousel-item">
                <img src="{{ asset('img/796113013.jpg') }}"
                     class="d-block w-100" alt="Indian Hotel Room">

                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width:700px;">
                        <h6 class="section-title text-white text-uppercase mb-3">Comfort & Stay</h6>
                        <h1 class="display-3 text-white mb-4">Enjoy Your Stay</h1>
                        <a href="{{ route('rooms.index') }}" class="btn btn-primary py-md-3 px-md-5 me-3">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 – Indian swimming pool -->
            <div class="carousel-item">
                <img src="{{ asset('img/796112995.jpg') }}"
                     class="d-block w-100" alt="Indian Hotel Pool">

                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width:700px;">
                        <h6 class="section-title text-white text-uppercase mb-3">Relax & Enjoy</h6>
                        <h1 class="display-3 text-white mb-4">Luxury Experience</h1>
                        <a href="{{ route('rooms.index') }}" class="btn btn-primary py-md-3 px-md-5 me-3">Explore</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

</div>

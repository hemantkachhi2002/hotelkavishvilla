<style>
    /* ================= ROOM CARD ================= */
    .room-item img {
        width: 100%;
        height: 240px;
        object-fit: cover;
    }

    .gap-2 {
        font-size: 12px;
        padding: -3px -5px;
        border-radius: 12px;
    }


    /* ================= READ MORE BUTTON ================= */
    .read-more-btn {
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 600;
        border: 2px solid #ffe0b2;
        background: #fff;
        color: #ff8c00;
        border-radius: 6px;
        transition: .3s;
    }

    .read-more-btn:hover {
        background: #ff8c00;
        color: #fff;
    }

    /* ================= MODAL ================= */
    .modal-room-img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 8px;
    }

    .room-desc {
        font-size: 15px;
        line-height: 1.8;
        color: #555;
    }
</style>
<div class="container-xxl py-5">
    <div class="container">

        <!-- HEADER -->
        <div class="text-center mb-5">
            <h6 class="section-title text-primary text-uppercase">Our Rooms</h6>
            <h1 class="mb-4">
                Explore Our <span class="text-primary text-uppercase">Rooms</span>
            </h1>
        </div>

        <div class="row g-4">

            @foreach ($rooms as $room)
                <div class="col-lg-4 col-md-6">
                    <div class="room-item shadow rounded overflow-hidden">

                        <!-- IMAGE -->
                        <div class="position-relative">
                            <img src="{{ asset($room->image) }}" alt="">
                            <small
                                class="position-absolute start-0 top-0 bg-primary text-white rounded py-1 px-3 ms-4 mt-3">
                                ₹{{ $room->price }} / Day-Night
                            </small>
                        </div>

                        <!-- CONTENT -->
                        <div class="p-4">

                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="mb-0">{{ $room->roomtype->name }}</h5>
                                <div class="text-primary">
                                    ★★★★★
                                </div>
                            </div>

                            <div class="d-flex mb-3 small text-muted">
                                <span class="border-end me-3 pe-3">
                                    <i class="fa fa-bed text-primary me-1"></i>
                                    {{ $room->no_beds }} Double Bed
                                </span>
                                <span class="border-end me-3 pe-3">
                                    <i class="fa fa-bath text-primary me-1"></i>Bath
                                </span>
                                <span>
                                    <i class="fa fa-wifi text-primary me-1"></i>Wifi
                                </span>
                            </div>

                            <!-- SHORT DESCRIPTION -->
                            <p class="text-body mb-3">
                                {{ \Illuminate\Support\Str::limit($room->desc, 120) }}
                            </p>

                            <!-- ACTIONS -->
                            <div class="d-flex justify-content-between align-items-center">

                                <button class="read-more-btn" data-bs-toggle="modal"
                                    data-bs-target="#roomModal{{ $room->id }}">
                                    READ MORE
                                </button>

                                @if (isset($searched))
                                    <div class="d-flex flex-column gap-2">

                                        <!-- PRIMARY ACTION : RESERVE -->
                                        <form method="POST" action="{{ route('orders.store') }}">
                                            @csrf
                                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                                            <input type="hidden" name="check_in" value="{{ $fields['check_in'] }}">
                                            <input type="hidden" name="check_out" value="{{ $fields['check_out'] }}">

                                            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                                                Reserve Room
                                            </button>
                                        </form>

                                        <!-- SECONDARY ACTIONS -->
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('rooms.index', $room->id) }}"
                                                class="btn btn-outline-primary w-50 py-2">
                                                View
                                            </a>

                                            <a href="{{ route('rooms.index', $room->id) }}"
                                                class="btn btn-dark w-50 py-2">
                                                Booking.
                                            </a>
                                        </div>

                                    </div>
                                @endif

                            </div>

                        </div>
                    </div>
                </div>

                <!-- ================= MODAL ================= -->
                <div class="modal fade" id="roomModal{{ $room->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">
                                    {{ $room->roomtype->name }} – Room No {{ $room->id }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <img src="{{ asset($room->image) }}" class="modal-room-img mb-4">

                                <div class="mb-3">
                                    <span class="badge bg-primary">
                                        ₹{{ $room->price }} / Day-Night
                                    </span>
                                </div>

                                <div class="mb-3 text-muted">
                                    <i class="fa fa-bed text-primary me-1"></i>{{ $room->no_beds }} Double Bed |
                                    <i class="fa fa-bath text-primary me-1"></i>Bath |
                                    <i class="fa fa-wifi text-primary me-1"></i>Wifi
                                </div>

                                <p class="room-desc">
                                    {{ $room->desc }}
                                </p>

                            </div>

                            <div class="modal-footer">
                                @if (isset($searched))
                                    <form method="POST" action="{{ route('orders.store') }}">
                                        @csrf
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                                        <input type="hidden" name="check_in" value="{{ $fields['check_in'] }}">
                                        <input type="hidden" name="check_out" value="{{ $fields['check_out'] }}">
                                        <button class="btn btn-success">
                                            Reserve This Room
                                        </button>
                                    </form>
                                @endif
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Close
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- ================= END MODAL ================= -->
            @endforeach

        </div>
    </div>
</div>
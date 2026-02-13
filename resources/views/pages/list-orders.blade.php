@extends('layouts.app')
@section('header')
    @include('layouts.header')
    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 p-0" style="background-image: url(img/carousel-1.jpg);">
        <div class="container-fluid page-header-inner py-5">
            <div class="container text-center pb-5">
                <h1 class="display-3 text-white mb-3 animated slideInDown">Rooms</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center text-uppercase">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Orders</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Page Header End -->
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h2>My Booking</h2>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="ordersTable">
                <thead>
                    <tr>
                        <th scope="col">Room Name</th>
                        <th scope="col">Check in</th>
                        <th scope="col">Check out</th>
                        <th scope="col">Total price</th>
                        <th scope="col">Booked on</th>
                        <th scope="col">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->room->roomtype->name }}</td>
                            <td>{{ $order->check_in }}</td>
                            <td>{{ $order->check_out }}</td>
                            <td>₹{{ $order->room->price * $order->stayDays }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-primary"
                                    onclick="downloadReceipt('{{ $order->room->roomtype->name }}', '{{ $order->check_in }}', '{{ $order->check_out }}', '{{ $order->room->price * $order->stayDays }}', '{{ $order->created_at->format('d M Y') }}')">
                                    Download Receipt
                                </button>
                            </td>
                        </tr>
                    @empty
                        <p class="text-primary fw-bold">You don't have any orders.</p>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Newsletter -->
    @include('sections.newsletter')

    <!-- jsPDF + AutoTable -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

    <script>
        async function downloadReceipt(roomName, checkIn, checkOut, totalPrice, bookedOn) {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();

            // === HEADER ===
            doc.setFontSize(18);
            doc.text("Hotel kavish villa", 70, 15);
            doc.setFontSize(12);
            doc.text("123 Beach Road, Goa - 403001", 70, 22);
            doc.text("Email: hotelkavishvilla@gmail.com | Phone: +91 99999 99999", 50, 28);
            doc.setLineWidth(0.5);
            doc.line(10, 32, 200, 32);

            // === TITLE ===
            doc.setFontSize(16);
            doc.text("Booking Receipt", 80, 42);
            doc.setFontSize(12);
            doc.text(`Date: ${new Date().toLocaleDateString()}`, 160, 42);

            // === TABLE ===
            const tableColumn = ["Description", "Details"];
            const tableRows = [
                ["Room Name", roomName],
                ["Check-in Date", checkIn],
                ["Check-out Date", checkOut],
                ["Total Amount", "₹" + totalPrice],
                ["Booked On", bookedOn],
            ];

            doc.autoTable({
                startY: 50,
                head: [tableColumn],
                body: tableRows,
                theme: 'grid',
                styles: {
                    fontSize: 12,
                    cellPadding: 4
                },
                headStyles: {
                    fillColor: [0, 102, 204]
                },
            });

            // === FOOTER ===
            const finalY = doc.lastAutoTable.finalY + 10;
            doc.setFontSize(12);
            doc.text("Payment Status: PAID", 14, finalY);
            doc.text("Payment Method: Online", 14, finalY + 8);
            doc.text("Receipt ID: #" + Math.floor(Math.random() * 100000), 14, finalY + 16);

            doc.setFontSize(10);
            doc.text("Thank you for booking with us!", 80, finalY + 30);
            doc.text("We look forward to hosting you again.", 70, finalY + 36);

            // === BORDER ===
            doc.setLineWidth(0.3);
            doc.rect(5, 5, 200, 287); // Border around page

            // === DOWNLOAD PDF ===
            doc.save(`Receipt-${roomName}.pdf`);
        }
    </script>
@endsection

@section('footer')
    @include('layouts.footer')
@endsection

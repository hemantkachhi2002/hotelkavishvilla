@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Customers Booking Summary</h3>
            </div>
            <div class="card-body">
                @if ($customers->isEmpty())
                    <p class="text-primary fw-bold">You don't have any customers.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Total Price</th>
                                    <th>Aadhar Number</th>
                                    <th>Aadhar Image</th>
                                    <th>Last Booking Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($customers as $customer)
                                    <tr>
                                        <td>{{ $customer->name }}</td>
                                        <td>{{ $customer->phone ?? 'N/A' }}</td>
                                        <td>{{ $customer->email }}</td>
                                        <td>₹{{ number_format($customer->total_price, 2) }}</td>
                                        <td>{{ $customer->aadhar ?? 'N/A' }}</td>
                                        <td><img src="{{ asset($customer->image) }}" width="100" height="80"></td>
                                        <td>{{ \Carbon\Carbon::parse($customer->created_at)->format('d M Y, h:i A') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

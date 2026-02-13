@extends('layouts.app')

@section('content')
@include('components.show-success')

<style>
/* ===== Professional Hotel Inventory Styles ===== */
body {
  background: #f4f6f9;
  font-family: 'Poppins', sans-serif;
}

.inventory-container {
  max-width: 1250px;
  margin: 40px auto;
  background: #ffffff;
  border-radius: 16px;
  padding: 30px 35px;
  box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
}

/* Header */
.inventory-container h2 {
  text-align: center;
  margin-bottom: 30px;
  color: #212529;
  font-weight: 700;
  font-size: 1.8rem;
  letter-spacing: 0.5px;
}
.inventory-container h2::before {
  content: "🍴 ";
}

/* Form */
.form-control, .form-select {
  border-radius: 8px;
  border: 1px solid #ced4da;
  transition: all 0.3s;
}
.form-control:focus, .form-select:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
label {
  font-weight: 600;
  color: #495057;
}
.btn-add {
  background: linear-gradient(45deg, #007bff, #0056d2);
  color: white;
  font-weight: 600;
  border-radius: 10px;
  transition: 0.3s;
}
.btn-add:hover {
  background: linear-gradient(45deg, #0056d2, #003da8);
  transform: translateY(-1px);
}

/* Table */
.table-responsive {
  margin-top: 30px;
  border-radius: 10px;
  overflow: hidden;
}
.table {
  border-collapse: separate;
  border-spacing: 0;
}
.table th {
  background: #007bff;
  color: #ffffff;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 0.9rem;
}
.table tbody tr {
  transition: all 0.2s ease-in-out;
}
.table tbody tr:hover {
  background-color: #f1f7ff;
}
.table td {
  vertical-align: middle;
}
.btn-delete {
  background: #dc3545;
  border: none;
  color: #fff;
  border-radius: 6px;
  padding: 5px 12px;
  font-size: 0.85rem;
  transition: 0.3s;
}
.btn-delete:hover {
  background: #bb2d3b;
}

/* Total Section */
.total-section {
  font-weight: 600;
  font-size: 1.15rem;
  color: #212529;
}

/* Generate Bill Button */
.btn-bill {
  background: linear-gradient(45deg, #198754, #0f6e43);
  color: #fff;
  border-radius: 10px;
  padding: 10px 25px;
  font-weight: 600;
  transition: 0.3s;
}
.btn-bill:hover {
  background: linear-gradient(45deg, #157347, #0b5032);
  transform: translateY(-1px);
}

/* Responsive */
@media (max-width: 768px) {
  .inventory-container {
    padding: 20px;
  }
  h2 {
    font-size: 1.5rem;
  }
  .table th, .table td {
    font-size: 0.85rem;
  }
  .btn-add, .btn-bill {
    width: 100%;
  }
  .total-section {
    text-align: center;
    margin-top: 15px;
  }
}
</style>

  <nav class="navbar" role="navigation" aria-label="Primary navigation">
        <a href="{{ route('home') }}" class="brand">
            <img src="http://localhost/hotelManagement-master/public/img/Screenshot_2025-10-28_135827-removebg-preview.png"
                alt="Hotel Kavish Villa Logo" />
            <span class="hotel-name">Hotel Kavish Villa</span>
        </a>
       
    </nav>

<div class="inventory-container">
  <h2>Hotel Inventory Management</h2>

  <!-- Add Inventory Form -->
  <form action="{{ route('admin.inventory.store') }}" method="POST" class="row g-3">
    @csrf
    <div class="col-md-4">
      <label class="form-label">Item Name</label>
      <input type="text" class="form-control" name="item_name" placeholder="Enter Item Name" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Category</label>
      <select class="form-select" name="category" required>
        <option value="">Select Category</option>
        <option>Vegetables</option>
        <option>Groceries</option>
        <option>Dairy</option>
        <option>Meat</option>
        <option>Cooking Oil</option>
        <option>Cleaning</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Worker Assigned</label>
      <input type="text" class="form-control" name="worker" placeholder="Chef, Helper..." required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Quantity</label>
      <input type="number" class="form-control" name="quantity" min="1" placeholder="Enter Quantity" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Unit Price (₹)</label>
      <input type="number" class="form-control" name="unit_price" min="1" placeholder="Enter Price" required>
    </div>
    <div class="col-md-4 d-flex align-items-end">
      <button type="submit" class="btn btn-add w-100">
        ➕ Add to Inventory
      </button>
    </div>
  </form>

  <!-- Inventory Table -->
  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Item</th>
          <th>Category</th>
          <th>Worker</th>
          <th>Qty</th>
          <th>Unit Price (₹)</th>
          <th>Total (₹)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($inventories as $item)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $item->item_name }}</td>
          <td>{{ $item->category }}</td>
          <td>{{ $item->worker }}</td>
          <td>{{ $item->quantity }}</td>
          <td>{{ number_format($item->unit_price, 2) }}</td>
          <td>{{ number_format($item->total, 2) }}</td>
          <td>
            <form action="{{ route('admin.inventory.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?')">
              @csrf
              @method('DELETE')
              <button class="btn-delete">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-muted">No inventory records found. Add your first item above!</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- Grand Total and Bill -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
    <div class="total-section mb-3 mb-md-0">
       Total: ₹{{ number_format($grandTotal, 2) }}
    </div>
    <a href="{{ route('admin.inventory.bill') }}" class="btn btn-bill">
      🧾 Generate Bill Receipt
    </a>
  </div>
</div>
@endsection

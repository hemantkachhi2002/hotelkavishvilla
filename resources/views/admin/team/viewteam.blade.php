@extends('layouts.app')

@section('content')
<div class="page-header mb-3">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Our Team Details</h3>
        </div>
        <div class="col-auto text-end">
            <a href="{{ route('admin.team.addteam') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Team Member
            </a>
        </div>
    </div>
</div>
<!-- Success Message -->
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<!-- Search Bar -->
<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" action="{{ route('admin.team.viewteam') }}">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" name="search" id="searchInput"
                    placeholder="Search team members..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
</div>
<!-- Team Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="teamTable" class="table table-hover table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>S. No.</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Position</th>
                        <th>About</th>
                        <th>Image</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ourpartners as $partner)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $partner->title }}</td>
                            <td>{{ $partner->category }}</td>
                            <td>{{ $partner->subtitle }}</td>
                            <td>{{ Str::limit($partner->meet_our_team, 40) }}</td>
                            <td>
                                @if ($partner->image)
                                    <img src="{{ asset($partner->image) }}" width="50" height="50"
                                        class="rounded-circle" style="object-fit: cover;">
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <!-- View Button -->
                                <button class="btn btn-info btn-sm view-btn"
                                    data-bs-toggle="modal" data-bs-target="#viewModal"
                                    data-name="{{ $partner->title }}"
                                    data-position="{{ $partner->subtitle }}"
                                    data-description="{{ $partner->meet_our_team }}"
                                    data-image="{{ $partner->image ? asset($partner->image) : '' }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <!-- Edit Button -->
                                <a href="{{ url('editteam/' . $partner->id) }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Delete Button -->
                                <form action="{{ route('admin.team.deleteteam', $partner->id) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this team member?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No team members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="d-flex justify-content-end mt-3">
            {{ $ourpartners->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="viewModalLabel">Team Member Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3" id="modalImage"></div>
                <p><strong>Name:</strong> <span id="modalName"></span></p>
                <p><strong>Position:</strong> <span id="modalPosition"></span></p>
                <p><strong>About:</strong> <span id="modalDescription"></span></p>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    // Fill modal with team details
    document.querySelectorAll('.view-btn').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('modalName').textContent = this.dataset.name;
            document.getElementById('modalPosition').textContent = this.dataset.position;
            document.getElementById('modalDescription').textContent = this.dataset.description;

            let img = this.dataset.image;
            document.getElementById('modalImage').innerHTML = img ?
                `<img src="${img}" width="120" height="120" class="rounded-circle" style="object-fit: cover;">`
                : `<span class="badge bg-secondary">No Image</span>`;
        });
    });
    // Client-side search filter
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#teamTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
        });
    });
</script>
@endpush

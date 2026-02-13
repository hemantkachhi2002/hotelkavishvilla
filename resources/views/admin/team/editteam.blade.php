@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="row">
        <div class="col">
            <h3 class="page-title">Edit Team Member</h3>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <!-- Success Message -->
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-block">
                <strong>{{ $message }}</strong>
            </div>
        @endif

        <!-- Edit Form -->
        <form action="{{ route('admin.team.updateteam', $ourpartner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" name="title"
                       value="{{ old('title', $ourpartner->title) }}" placeholder="Enter name">
                @error('title')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Meet Our Team -->
            <div class="form-group">
                <label for="meet_our_team">Meet Our Team</label>
                <select class="form-control" name="meet_our_team" id="meet_our_team">
                    <option value="">Select Meet Our Team</option>
                    <option value="Leadership" {{ old('meet_our_team', $ourpartner->meet_our_team) == 'Leadership' ? 'selected' : '' }}>Leadership</option>
                    <option value="Management Services" {{ old('meet_our_team', $ourpartner->meet_our_team) == 'Management Services' ? 'selected' : '' }}>Management Services</option>
                    <option value="Worker" {{ old('meet_our_team', $ourpartner->meet_our_team) == 'Worker' ? 'selected' : '' }}>Worker</option>
                    <option value="Interns" {{ old('meet_our_team', $ourpartner->meet_our_team) == 'Interns' ? 'selected' : '' }}>Interns</option>
                </select>
                @error('meet_our_team')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Category -->
            <div class="form-group">
                <label for="category">Category</label>
                <select class="form-control" name="category" id="category">
                    <option value="">Select Category</option>
                </select>
                @error('category')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Position -->
            <div class="form-group">
                <label>Position</label>
                <input type="text" class="form-control" name="subtitle"
                       value="{{ old('subtitle', $ourpartner->subtitle) }}" placeholder="Enter position">
                @error('subtitle')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Image -->
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" class="form-control" id="image" name="image" onchange="previewImage(event)">
                <div id="imagePreviewContainer" style="margin-top: 10px;">
                    @if ($ourpartner->image)
                        <img id="imagePreview" src="{{ asset($ourpartner->image) }}" alt="Image Preview"
                             class="d-block rounded" height="90" style="display:block;" />
                    @else
                        <img id="imagePreview" src="" alt="Image Preview"
                             class="d-block rounded" height="90" style="display:none;" />
                    @endif
                </div>
                @error('image')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <!-- Submit -->
            <button type="submit" class="btn btn-primary">Update Team</button>
        </form>
    </div>
</div>

<script>
    // Function to preview image
    function previewImage(event) {
        const reader = new FileReader();
        const imagePreview = document.getElementById('imagePreview');
        reader.onload = function() {
            imagePreview.src = reader.result;
            imagePreview.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // Populate category options dynamically
    function loadCategories(selectedTeam, selectedCategory) {
        const categorySelect = document.getElementById('category');
        categorySelect.innerHTML = '<option value="">Select Category</option>';

        let options = [];
        if (selectedTeam === 'Leadership') {
            options = ['Founder', 'Co-Founder', 'Advisors', 'Investors'];
        } else if (selectedTeam === 'Management Services') {
            options = ['Previous Manager', 'Current Manager', 'Technology Developer'];
        } else if (selectedTeam === 'Worker') {
            options = ['Senior Worker', 'Junior Worker', 'Support Staff'];
        } else if (selectedTeam === 'Interns') {
            options = ['Previous Intern', 'Current Intern'];
        }

        options.forEach(function(option) {
            const optElement = document.createElement('option');
            optElement.value = option;
            optElement.textContent = option;
            categorySelect.appendChild(optElement);
        });

        if (selectedCategory) {
            categorySelect.value = selectedCategory;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const selectedTeam = "{{ old('meet_our_team', $ourpartner->meet_our_team) }}";
        const selectedCategory = "{{ old('category', $ourpartner->category) }}";
        loadCategories(selectedTeam, selectedCategory);

        document.getElementById('meet_our_team').addEventListener('change', function() {
            loadCategories(this.value, "");
        });
    });
</script>
@endsection

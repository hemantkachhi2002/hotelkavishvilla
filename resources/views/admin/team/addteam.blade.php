@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="row">
        <div class="col">
            <h3 class="page-title">Add Team Member</h3>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <!-- Display success message -->
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-block">
                <strong>{{ $message }}</strong>
            </div>
        @endif

        <!-- Team Member Form -->
        <form action="{{ route('admin.team.addteam') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="title">Name</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="Enter Name">
                @error('title')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Meet Our Team -->
            <div class="form-group">
                <label for="meet_our_team">Meet Our Team</label>
                <select class="form-control" name="meet_our_team" id="meet_our_team">
                    <option value="">Select Team Type</option>
                    <option value="Leadership" {{ old('meet_our_team') == 'Leadership' ? 'selected' : '' }}>Leadership</option>
                    <option value="Management Services" {{ old('meet_our_team') == 'Management Services' ? 'selected' : '' }}>Management Services</option>
                    <option value="Worker" {{ old('meet_our_team') == 'Worker' ? 'selected' : '' }}>Worker</option>
                    <option value="Interns" {{ old('meet_our_team') == 'Interns' ? 'selected' : '' }}>Interns</option>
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
                <label for="subtitle">Position</label>
                <input type="text" class="form-control" id="subtitle" name="subtitle" value="{{ old('subtitle') }}" placeholder="Enter Position">
                @error('subtitle')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Image Upload -->
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" class="form-control" id="image" name="image" onchange="previewImage(event)">
                <div id="imagePreviewContainer" style="margin-top: 10px;">
                    <img id="imagePreview" src="" alt="Image Preview" class="d-block rounded" height="90" style="display:none;" />
                </div>
                @error('image')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary">Add Team</button>
        </form>
    </div>
</div>

<script>
    // Preview selected image
    function previewImage(event) {
        const reader = new FileReader();
        const imagePreview = document.getElementById('imagePreview');

        reader.onload = function() {
            imagePreview.src = reader.result;
            imagePreview.style.display = 'block';
        };

        reader.readAsDataURL(event.target.files[0]);
    }

    // Dynamic Category dropdown
    document.getElementById('meet_our_team').addEventListener('change', function() {
        const categorySelect = document.getElementById('category');
        categorySelect.innerHTML = '<option value="">Select Category</option>';

        const meetOurTeam = this.value;
        let options = [];

        if (meetOurTeam === 'Leadership') {
            options = ['Founder', 'Co-Founder', 'Advisors', 'Investors'];
        } else if (meetOurTeam === 'Management Services') {
            options = ['Previous Manager', 'Current Manager', 'Technology Developer'];
        } else if (meetOurTeam === 'Worker') {
            options = ['Senior Worker', 'Junior Worker', 'Support Staff'];
        } else if (meetOurTeam === 'Interns') {
            options = ['Previous Intern', 'Current Intern'];
        }

        options.forEach(function(option) {
            const optElement = document.createElement('option');
            optElement.value = option;
            optElement.textContent = option;
            categorySelect.appendChild(optElement);
        });
    });
</script>
@endsection
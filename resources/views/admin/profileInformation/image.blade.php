@extends('admin.layouts.master')
@section('content')
<div class="container py-5">
    <!-- For demo purpose -->
    <header class="text-white text-center bg-grey">
        <h1 class="display-4"></h1>
        <p class="lead mb-0"></p>
        <p class="mb-5 font-weight-light">
            <a href="https://bootstrapious.com" class="text-white">
                <u></u>
            </a>
        </p>
        <br>
        <br>
        <img src="https://bootstrapious.com/i/snippets/sn-img-upload/image.svg" alt="" width="150" class="mb-4">
    </header>
    <div class="row py-4">
        <div class="col-lg-6 mx-auto">

            <!-- Upload image input-->
            <form action="{{route('profile.image.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                @method('put')
                <!-- Existing Profile Image Display -->
                    @if (!empty(auth()->user()->avatar))
                    <div class="existing-profile-image text-center mb-3">
                        <img src="{{ asset('storage/users-avatar/' . auth()->user()->avatar) }}" alt="Current Profile Image" class="img-fluid rounded-circle shadow-sm" style="max-width: 150px;">
                        <span class="text-muted d-block">Current Profile Image</span>
                    </div>
                @endif
                <!-- Upload Section -->
                <div class="d-flex align-items-center justify-content-between mb-3 px-2 py-2 rounded-pill bg-white shadow-sm">
                    <!-- Hidden File Input -->
                    <input id="upload" type="file" onchange="readURL(this);" name="image" class="form-control border-0" accept=".jpg, .png, image/jpeg, image/png" style="display: none;">

                    <!-- Placeholder for File Name -->
                    <span id="file-chosen" class="text-muted">No file chosen</span>

                    <!-- Label (Custom Button) -->
                    <label for="upload" class="btn btn-light m-0 rounded-pill px-4">
                        <small class="text-uppercase font-weight-bold text-muted">Choose file</small>
                    </label>
                </div>

                <!-- Image Preview -->
                <div class="image-area text-center mt-3" style="display: none;">
                    <img id="imageResult" src="#" alt="" class="img-fluid rounded-circle shadow-sm mx-auto d-block" style="max-width: 150px;">
                </div>
                <br>
                <!-- Upload Button -->
                <div class="col-lg-4 mx-auto">
                    <div class="form-group">
                        <button class="btn btn-md btn-primary btn-block">Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Styles -->
<style>
    .existing-profile-image img {
        border: 2px solid #ddd;
        padding: 5px;
        background-color: #f8f9fa;
    }
    .image-area img {
        border: 2px solid #ddd;
        padding: 5px;
        background-color: #f8f9fa;
    }
</style>

<!-- JavaScript for Image Preview -->
<script>
    function readURL(input) {
        const fileChosen = document.getElementById('file-chosen');
        const imageResult = document.getElementById('imageResult');
        const imageArea = document.querySelector('.image-area');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                // Display the chosen image
                imageResult.src = e.target.result;
                imageResult.style.display = 'block';
                imageArea.style.display = 'block'; // Make the image-area visible
            };
            reader.readAsDataURL(input.files[0]);

            // Update file name display
            fileChosen.textContent = input.files[0].name;
        } else {
            // Reset preview and file name if no file is selected
            imageResult.src = '#';
            imageResult.style.display = 'none';
            imageArea.style.display = 'none'; // Hide the image-area
            fileChosen.textContent = 'No file chosen';
        }
    }
</script>
@endsection

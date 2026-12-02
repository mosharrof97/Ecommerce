@extends('admin.layouts.admin')

@section('content')

    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h6>Edit Site Settings</h6>
        </div>
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.site-settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Site Name -->
                <div class="form-group mb-3">
                    <label for="site_name">Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $settings->site_name ?? '') }}" required>
                </div>

                <!-- Tagline -->
                <div class="form-group  mb-3">
                    <label for="tagline">Tagline</label>
                    <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $settings->tagline ?? '') }}">
                </div>

                <!-- Meta Title -->
                <div class="form-group mb-3">
                    <label for="meta_title">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $settings->meta_title ?? '') }}">
                </div>

                <!-- Meta Description -->
                <div class="form-group mb-3">
                    <label for="meta_description">Meta Description</label>
                    <textarea name="meta_description" class="form-control">{{ old('meta_description', $settings->meta_description ?? '') }}</textarea>
                </div>

                <!-- Meta Keywords -->
                <div class="form-group mb-3">
                    <label for="meta_keywords">Meta Keywords</label>
                    <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $settings->meta_keywords ?? '') }}">
                </div>

                <!-- Contact Email -->
                <div class="form-group mb-3">
                    <label for="contact_email">Contact Email</label>
                    <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings->contact_email ?? '') }}">
                </div>

                <!-- Contact Phone -->
                <div class="form-group mb-3">
                    <label for="contact_phone">Contact Phone</label>
                    <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $settings->contact_phone ?? '') }}">
                </div>

                <!-- Address -->
                <div class="form-group mb-3">
                    <label for="address">Address</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $settings->address ?? '') }}">
                </div>

                <!-- Footer Text -->
                <div class="form-group mb-3">
                    <label for="footer_text">Footer Text</label>
                    <textarea name="footer_text" class="form-control">{{ old('footer_text', $settings->footer_text ?? '') }}</textarea>
                </div>

               

                <div class="form-group mb-3">
                    <label for="logo" class="form-label">Site Logo</label>

                    <input type="file" name="logo" id="logo" class="form-control" accept="image/*">

                    <div class="mt-3">
                        <label class="form-label">Logo Preview</label>
                        <div>
                            <img id="logoPreview" src="{{ $settings->logo ? Storage::url($settings->logo) : '' }}"
                                alt="Logo Preview" style=" width: 150px; height: 100px; object-fit: contain; border: 1px solid #ddd; padding: 5px;  border-radius: 5px; {{ $settings->logo ? '' : 'display:none;' }} ">
                        </div>
                    </div>

                    @error('logo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>


                <!-- Submit Button -->
                <button type="submit" class="btn btn-success mt-3">Update Settings</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('logo').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('logoPreview');

            if (file) {
                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image.');
                    event.target.value = '';
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        });
    </script>
@endsection

@extends('admin.layouts.admin')

@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6>{{ __('cms.landing.create') }}</h6>
        </div>

        <div class="card-body">
            <form id="pageForm" action="{{ route('admin.landing.page.update', $landingPage->slug) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')


                <div class="row">

                    <div class="col-sm-12 mb-3">
                        <label class="form-label">Product</label>
                        <select name="product_id"   class="form-control @error('product_id') is-invalid @enderror">
                            <option value="">Select</option>
                            @foreach ( $products as $product )
                                <option value="{{ $product->id }}" {{ $landingPage->product_id == $product->id ? 'selected' : '' }}>{{ $product->translation?->name ?? '---' }}</option>
                            @endforeach
                            
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="col-sm-12 mb-3">
                        <label class="form-label">Page</label>
                        <select name="page_id"   class="form-control @error('page_id') is-invalid @enderror">
                            <option value="">Select</option>
                            @foreach ( $pages as $page )
                                <option value="{{ $page->id }}" {{ $landingPage->page_id == $page->id ? 'selected' : '' }}>{{ $page->name ?? '---' }}</option>
                            @endforeach                            
                        </select>
                        @error('page_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                   
                </div>

                <button type="submit" class="btn btn-primary mt-3">{{ __('cms.pages.form_save') }}</button>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if ($errors->any())
                var firstErrorElement = document.querySelector('.is-invalid');
                if (firstErrorElement) {
                    var tabPane = firstErrorElement.closest('.tab-pane');
                    if (tabPane) {
                        var tabId = tabPane.getAttribute('id');
                        var triggerEl = document.querySelector(`button[data-bs-target="#${tabId}"]`);
                        if (triggerEl) {
                            var tab = new bootstrap.Tab(triggerEl);
                            tab.show();
                        }
                    }
                }
            @endif
        });
    </script>

    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
    <script>
        const LANG_CODES = {!! json_encode($activeLanguages->pluck('code')) !!};
        const CKEDITORS = {};

        document.querySelectorAll('.ck-editor-multi-languages').forEach((el) => {
            const id = el.id;
            ClassicEditor.create(el)
                .then(editor => {
                    CKEDITORS[id] = editor;
                })
                .catch(error => {
                    console.error('CKEditor init error', error);
                });
        });

        function previewImage(input, langCode) {
            var file = input.files[0];
            var previewElement = document.getElementById('image_preview_' + langCode);
            var previewImage = document.getElementById('image_preview_img_' + langCode);
            var hiddenInput = document.getElementById('image_base64_' + langCode);

            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    previewElement.style.display = 'block';
                    previewImage.src = e.target.result;
                    hiddenInput.value = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                previewElement.style.display = 'none';
                previewImage.src = '';
                hiddenInput.value = '';
            }
        }

        function base64ToFile(dataurl, baseName) {
            if (!dataurl || dataurl.indexOf(',') === -1) return null;
            var arr = dataurl.split(',');
            var mimeMatch = arr[0].match(/data:(.*);base64/);
            if (!mimeMatch) return null;
            var mime = mimeMatch[1];
            var ext = mime.split('/')[1].split('+')[0];
            if (ext === 'jpeg') ext = 'jpg';
            var bstr = atob(arr[1]);
            var n = bstr.length;
            var u8arr = new Uint8Array(n);
            for (var i = 0; i < n; i++) {
                u8arr[i] = bstr.charCodeAt(i);
            }
            var filename = baseName + '.' + ext;
            return new File([u8arr], filename, {
                type: mime
            });
        }

        document.getElementById('pageForm').addEventListener('submit', function(e) {
            for (const code of LANG_CODES) {
                const textareaId = 'content_' + code;
                const editor = CKEDITORS[textareaId];
                if (editor) {
                    const textarea = document.getElementById(textareaId);
                    if (textarea) textarea.value = editor.getData();
                }
            }

            for (const code of LANG_CODES) {
                const fileInput = document.getElementById('image_file_' + code);
                const base64Input = document.getElementById('image_base64_' + code);

                if (fileInput && fileInput.files.length === 0 && base64Input && base64Input.value) {
                    try {
                        const f = base64ToFile(base64Input.value, 'image_' + code);
                        if (f) {
                            const dataTransfer = new DataTransfer();
                            dataTransfer.items.add(f);
                            fileInput.files = dataTransfer.files;
                        }
                    } catch (err) {
                        console.error('base64 -> File conversion failed for', code, err);
                    }
                }
            }
        });
    </script>
@endsection

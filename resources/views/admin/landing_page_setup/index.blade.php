@extends('admin.layouts.admin')

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@endsection

@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="mb-0">{{ __('cms.pages.title') }}</h6>
        </div>
        <div class="card-body">
            <table id="pagesTable" class="table table-bordered mt-4 dt-style">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Page Name</th>
                        <th>Status</th>
                        <th>{{ __('cms.pages.table_actions') }}</th>
                    </tr>
                </thead>
                
            </table>
        </div>
    </div>

    <!-- Delete Page Modal -->
    <div class="modal fade" id="deletePageModal" tabindex="-1" aria-labelledby="deletePageModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('cms.pages.delete_modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">{{ __('cms.pages.delete_modal_text') }}</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('cms.pages.delete_modal_cancel') }}</button>
                    <button type="button" class="btn btn-danger"
                        id="confirmDeletePage">{{ __('cms.pages.delete_modal_delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/toastr.min.js') }}"></script>

    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}", "{{ __('cms.pages.toastr_success') }}", {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: 5000
            });
        </script>
    @endif

    <script>
        let pageToDeleteId = null;

        $(document).ready(function() {
            const table = $('#pagesTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                destroy: true,
                
                ajax: {
                    url: "{{ route('admin.landing.page.data') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}"
                    }
                },
                columns: [
                    {
                        data: 'product_name',
                        name: 'product_name'
                    },
                    {
                        data: 'page_name',
                        name: 'page_name'
                    },
                   {
                        data: 'status',
                        name: 'status', 
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            var isChecked = data ? 'checked' : '';
                            return `<label class="switch">
                                <input type="checkbox" class="toggle-status"  data-id="${row.id}" ${isChecked}>
                                    <span class="slider round"></span>
                                </label>`;
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                pageLength: 10
            });

            window.deletePage = function(id) {
               
                pageToDeleteId = id;
                $('#deletePageModal').modal('show');
            };

            $('#confirmDeletePage').off('click').on('click', function() {
                if (!pageToDeleteId) return;

                $.ajax({
                    url: '{{ route('admin.landing.page.destroy', ':id') }}'.replace(':id',
                        pageToDeleteId),
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        _method: 'DELETE'
                    },
                    success: function(response) {
                        table.ajax.reload();
                        $('#deletePageModal').modal('hide');
                        toastr.error(response.message ||
                            "{{ __('cms.pages.toastr_success') }}");
                    },
                    error: function() {
                        toastr.error("{{ __('cms.pages.toastr_error') }}");
                        $('#deletePageModal').modal('hide');
                    }
                });
            });

            
            $(document).on('change', '.toggle-status', function() {
                var landingId = $(this).data('id');
                var newStatus = $(this).prop('checked') ? 1 : 0;
                
                updateLandingPageStatus(landingId, newStatus);
            });
        });


        function updateLandingPageStatus(id, status) {
            $.ajax({
                url: '{{ route('admin.landing.page.updateStatus') }}',
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        $('#pagesTable').DataTable().ajax.reload();
                        toastr.success(response.message, "Success", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: 5000
                        });
                    } else {
                        toastr.error(response.message, "Error", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: 5000
                        });
                    }
                },
                error: function(xhr) {
                    toastr.error("Error updating product status! Please try again.", "Error", {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                    });
                }
            });
        }
    </script>
@endsection

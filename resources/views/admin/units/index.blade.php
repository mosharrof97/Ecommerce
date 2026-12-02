@extends('admin.layouts.admin')

@section('css')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@endsection

@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">{{ __('cms.units.heading') }}
            </h6>
        </div>

        <div class="card-body">
            <table id="units-table" class="table table-bordered mt-4 dt-style">
                <thead>
                    <tr>
                        <th>{{ __('cms.units.id') }}</th>
                        <th>{{ __('cms.units.name') }}</th>
                        {{-- <th>{{ __('cms.units.status') }}</th> --}}
                        <th>{{ __('cms.units.action') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteunitModal" tabindex="-1" aria-labelledby="deleteunitModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteunitModalLabel">{{ __('cms.units.massage_confirm') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"> {{ __('cms.units.confirm_delete') }}</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('cms.units.massage_cancel') }}</button>
                    <button type="button" class="btn btn-danger"
                        id="confirmDeleteunit">{{ __('cms.units.massage_delete') }}</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Delete Modal -->
@endsection

@section('js')
    {{-- <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script> --}}
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    @php
        $datatableLang = __('cms.datatables');
    @endphp

    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}", "{{ __('cms.units.success') }}", {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: 5000
            });
        </script>
    @endif

    <script>
        $(document).ready(function() {
            $('#units-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.units.getData') }}",
                    type: 'GET',
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                    }
                },

                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    /**{
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row) {
                            // Render a toggle switch based on the status value
                            var isChecked = data ? 'checked' : ''; // If active, checked
                            return `<label class="switch">
                                <input type="checkbox" class="toggle-status" data-id="${row.id}" ${isChecked}>
                                <span class="slider round"></span>
                            </label>`;
                        }
                    },**/
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            var editBtn =
                                '<span class="border border-edit dt-trash rounded-3 d-inline-block" ><a href="/admin/units/' +
                                row.id +
                                '/edit" class=""><i class="bi bi-pencil-fill pencil-edit-color"></i></a></span>';
                            var deleteBtn =
                                '<span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteunit(' +
                                row.id + ')"> <i class="bi bi-trash-fill text-danger"></i> </span>';
                            return editBtn + ' ' + deleteBtn;
                        }
                    }
                ],


                pageLength: 10,
                language: @json($datatableLang)
            });

            // Handle toggle switch (activate/deactivate status)
            /**{{-- $(document).on('change', '.toggle-status', function() {
                var unitId = $(this).data('id');
                var isActive = $(this).prop('checked') ? 1 : 0; // 1 for active, 0 for inactive
                $.ajax({
                    url: '{{ route('admin.units.updateStatus') }}',
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: unitId,
                        status: isActive
                    },
                    success: function(response) {
                        // Optionally show a success message
                        if (response.success) {
                            toastr.success(response.message, "Updated", {
                                closeButton: true,
                                progressBar: true,
                                positionClass: "toast-top-right",
                                timeOut: 5000
                            });
                        } else {
                            toastr.error(response.message, "Failed", {
                                closeButton: true,
                                progressBar: true,
                                positionClass: "toast-top-right",
                                timeOut: 5000
                            });
                        }
                    },
                    error: function() {
                        // Optionally show an error message
                        alert('Error updating status!');
                        // Revert the toggle if something goes wrong
                        $(this).prop('checked', !isActive);
                    }
                });
            }); --}}**/

        });


        let unitToDeleteId = null;

        function deleteunit(id) {
            unitToDeleteId = id;
            $('#deleteunitModal').modal('show');

            $('#confirmDeleteunit').off('click').on('click', function() {
                if (unitToDeleteId !== null) {
                    $.ajax({
                        url: '{{ route('admin.units.destroy', ':id') }}'.replace(':id', unitToDeleteId),
                        method: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}",
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#units-table').DataTable().ajax.reload();
                                console.log(response.message);

                                toastr.error(response.message, "{{ __('cms.units.success') }}", {
                                    closeButton: true,
                                    progressBar: true,
                                    positionClass: "toast-top-right",
                                    timeOut: 5000
                                });

                                $('#deleteunitModal').modal('hide');
                            } else {
                                console.log(response.message);
                            }
                        },
                        error: function(xhr) {
                            console.log('Error deleting unit!');
                            $('#deleteunitModal').modal('hide');
                        }
                    });
                }
            });
        }
    </script>
@endsection


@extends('admin.layouts.admin')

@section('title', 'Global Delivery Zones')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="mb-1">Global Delivery Zones</h4>
            <p class="text-muted mb-0">
                Manage delivery locations shared by all shops.
            </p>
        </div>

        <button type="button" class="btn btn-primary" id="addZoneBtn">
            <i class="bi bi-plus-lg me-1"></i> Add New Zone
        </button>
    </div>

    <div class="alert alert-info border-0">
        <i class="bi bi-globe2 me-2"></i>
        These zones are global. All shops will use the same delivery locations.
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <strong>Delivery Zone List</strong>
            <span class="badge bg-secondary ms-2">{{ $zones->count() }} Zones</span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">#</th>
                            <th>Zone Name</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Parent Zone</th>
                            <th>Children</th>
                            <th>Status</th>
                            <th>Sort</th>
                            <th width="140">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($zones as $index => $zone)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $zone->name }}</strong>
                                    @if($zone->description)
                                        <div class="small text-muted">
                                            {{ Str::limit($zone->description, 55) }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <code>{{ $zone->code }}</code>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $zone->type_label }}
                                    </span>
                                </td>

                                <td>{{ $zone->parent?->name ?? '—' }}</td>

                                <td>{{ $zone->children_count }}</td>

                                <td>
                                    @if($zone->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>{{ $zone->sort_order }}</td>

                                <td>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary edit-zone"
                                        data-zone="{{ $zone->id }}"
                                        data-name="{{ $zone->name }}"
                                        data-code="{{ $zone->code }}"
                                        data-type="{{ $zone->zone_type }}"
                                        data-parent="{{ $zone->parent_id }}"
                                        data-description="{{ $zone->description }}"
                                        data-active="{{ $zone->is_active ? 1 : 0 }}"
                                        data-sort="{{ $zone->sort_order }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger delete-zone"
                                        data-id="{{ $zone->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No delivery zones found. Add your first zone.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Add/Edit Modal --}}
<div class="modal fade" id="zoneModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="zoneForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="zoneModalTitle">Add Delivery Zone</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="zone_id">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Zone Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="name"
                                placeholder="Example: Dhaka" required>
                            <div class="invalid-feedback" data-error="name"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Unique Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="code" id="code"
                                placeholder="Example: DHAKA" required>
                            <div class="invalid-feedback" data-error="code"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Zone Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="zone_type" id="zone_type" required>
                                <option value="">Select Type</option>
                                @foreach(\App\Models\DeliveryZone::TYPES as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" data-error="zone_type"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Parent Zone</label>
                            <select class="form-select" name="parent_id" id="parent_id">
                                <option value="">No Parent</option>
                                @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}"
                                        data-type="{{ $parent->zone_type }}">
                                        {{ $parent->name }} ({{ $parent->type_label }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" data-error="parent_id"></div>
                            <small class="text-muted">
                                Country has no parent. Other types require their previous hierarchy level.
                            </small>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="description"
                                rows="3" placeholder="Optional description"></textarea>
                            <div class="invalid-feedback" data-error="description"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Sort Order</label>
                            <input type="number" min="0" class="form-control"
                                name="sort_order" id="sort_order" value="0">
                            <div class="invalid-feedback" data-error="sort_order"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="is_active" id="is_active">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <div class="invalid-feedback" data-error="is_active"></div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary" id="saveZoneBtn">
                        Save Zone
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(function () {
    const modalElement = document.getElementById('zoneModal');
    const zoneModal = new bootstrap.Modal(modalElement);

    const storeUrl = @json(route('admin.delivery-zones.store'));
    const updateUrl = @json(route('admin.delivery-zones.update', ['deliveryZone' => '__ID__']));
    const deleteUrl = @json(route('admin.delivery-zones.destroy', ['deliveryZone' => '__ID__']));

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': @json(csrf_token()),
            'Accept': 'application/json'
        }
    });

    function clearErrors() {
        $('#zoneForm .form-control, #zoneForm .form-select')
            .removeClass('is-invalid');

        $('[data-error]').text('');
    }

    function showErrors(errors) {
        clearErrors();

        $.each(errors, function (field, messages) {
            const input = $('[name="' + field + '"]');

            input.addClass('is-invalid');
            $('[data-error="' + field + '"]').text(messages[0]);
        });
    }

    function resetForm() {
        $('#zoneForm')[0].reset();
        $('#zone_id').val('');
        $('#sort_order').val(0);
        $('#is_active').val('1');
        clearErrors();
    }

    $('#addZoneBtn').on('click', function () {
        resetForm();
        $('#zoneModalTitle').text('Add Delivery Zone');
        $('#saveZoneBtn').text('Save Zone');
        zoneModal.show();
    });

    $('#zone_type').on('change', function () {
        const type = $(this).val();

        const parentTypes = {
            country: [],
            division: ['country'],
            district: ['division'],
            city: ['district'],
            area: ['city']
        };

        const allowed = parentTypes[type] || [];

        $('#parent_id option').each(function () {
            const value = $(this).val();

            if (!value) {
                $(this).prop('hidden', false);
                return;
            }

            const parentType = $(this).data('type');
            $(this).prop('hidden', !allowed.includes(parentType));
        });

        if (!allowed.length) {
            $('#parent_id').val('');
        } else {
            const selected = $('#parent_id option:selected');
            if (selected.val() && !allowed.includes(selected.data('type'))) {
                $('#parent_id').val('');
            }
        }
    });

    $('#name').on('input', function () {
        if (!$('#zone_id').val()) {
            const code = $(this).val()
                .trim()
                .toUpperCase()
                .replace(/[^A-Z0-9]+/g, '-')
                .replace(/^-|-$/g, '');

            $('#code').val(code);
        }
    });

    $(document).on('click', '.edit-zone', function () {
        resetForm();

        const button = $(this);

        $('#zone_id').val(button.data('zone'));
        $('#name').val(button.data('name'));
        $('#code').val(button.data('code'));
        $('#zone_type').val(button.data('type')).trigger('change');
        $('#parent_id').val(button.data('parent') || '');
        $('#description').val(button.attr('data-description') || '');
        $('#is_active').val(button.data('active'));
        $('#sort_order').val(button.data('sort'));

        $('#zoneModalTitle').text('Edit Delivery Zone');
        $('#saveZoneBtn').text('Update Zone');

        zoneModal.show();
    });

    $('#zoneForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const id = $('#zone_id').val();
        const url = id ? updateUrl.replace('__ID__', id) : storeUrl;
        const method = id ? 'PUT' : 'POST';

        const button = $('#saveZoneBtn');
        button.prop('disabled', true).text('Saving...');

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),

            success: function (response) {
                zoneModal.hide();
                alert(response.message);
                window.location.reload();
            },

            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    showErrors(xhr.responseJSON.errors);
                    return;
                }

                alert(xhr.responseJSON?.message || 'Something went wrong.');
            },

            complete: function () {
                button.prop('disabled', false)
                    .text(id ? 'Update Zone' : 'Save Zone');
            }
        });
    });

    $(document).on('click', '.delete-zone', function () {
        const id = $(this).data('id');

        if (!confirm('Are you sure you want to delete this delivery zone?')) {
            return;
        }

        $.ajax({
            url: deleteUrl.replace('__ID__', id),
            type: 'DELETE',

            success: function (response) {
                alert(response.message);
                window.location.reload();
            },

            error: function (xhr) {
                alert(xhr.responseJSON?.message || 'Unable to delete this zone.');
            }
        });
    });
});
</script>
@endsection


@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="mb-1">Delivery Methods</h4>
            <p class="text-muted mb-0">
                Manage global delivery methods used by all shops.
            </p>
        </div>

        <button type="button" class="btn btn-primary" id="addMethodBtn">
            <i class="fas fa-plus me-1"></i> Add Delivery Method
        </button>
    </div>

    <div id="responseMessage"></div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">#</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Method Type</th>
                            <th>Surcharge</th>
                            <th>Estimated Days</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($deliveryMethods as $key => $method)
                            <tr>
                                <td>
                                    {{ $deliveryMethods->firstItem() + $key }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $method->name }}
                                </td>

                                <td>
                                    <code>{{ $method->code }}</code>
                                </td>

                                <td>
                                    {{ ucwords(str_replace('_', ' ', $method->method_type)) }}
                                </td>

                                <td>
                                    @if($method->surcharge_type === 'percentage')
                                        {{ number_format((float) $method->surcharge_amount, 2) }}%
                                    @else
                                        ৳{{ number_format((float) $method->surcharge_amount, 2) }}
                                    @endif
                                </td>

                                <td>
                                    @if($method->estimated_min_days !== null || $method->estimated_max_days !== null)
                                        {{ $method->estimated_min_days ?? '—' }}
                                        -
                                        {{ $method->estimated_max_days ?? '—' }} days
                                    @else
                                        <span class="text-muted">Not specified</span>
                                    @endif
                                </td>

                                <td>
                                    @if($method->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>{{ $method->sort_order }}</td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary editMethodBtn"
                                        data-id="{{ $method->id }}"
                                        data-name="{{ $method->name }}"
                                        data-code="{{ $method->code }}"
                                        data-method-type="{{ $method->method_type }}"
                                        data-surcharge-type="{{ $method->surcharge_type }}"
                                        data-surcharge-amount="{{ $method->surcharge_amount }}"
                                        data-min-days="{{ $method->estimated_min_days }}"
                                        data-max-days="{{ $method->estimated_max_days }}"
                                        data-active="{{ $method->is_active ? 1 : 0 }}"
                                        data-sort-order="{{ $method->sort_order }}"
                                        data-update-url="{{ route('admin.delivery-methods.update', $method->id) }}"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger deleteMethodBtn"
                                        data-url="{{ route('admin.delivery-methods.destroy', $method->id) }}"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    No delivery methods found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $deliveryMethods->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Create / Edit Modal --}}
<div class="modal fade" id="methodModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="methodForm">
                @csrf

                <input type="hidden" id="methodId">

                <div class="modal-header">
                    <h5 class="modal-title" id="methodModalTitle">
                        Add Delivery Method
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="formErrors"></div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Method Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" maxlength="100" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Method Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="code" class="form-control" maxlength="50" placeholder="standard_delivery" required>
                            <div class="form-text">Use letters, numbers, hyphens or underscores.</div>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Method Type <span class="text-danger">*</span></label>
                            <select name="method_type" id="method_type" class="form-select" required>
                                <option value="standard">Standard</option>
                                <option value="express">Express</option>
                                <option value="same_day">Same Day</option>
                                <option value="next_day">Next Day</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Surcharge Type <span class="text-danger">*</span></label>
                            <select name="surcharge_type" id="surcharge_type" class="form-select" required>
                                <option value="fixed">Fixed Amount (৳)</option>
                                <option value="percentage">Percentage (%)</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Surcharge Amount <span class="text-danger">*</span></label>
                            <input type="number" name="surcharge_amount" id="surcharge_amount"
                                   class="form-control" min="0" step="0.01" value="0" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Minimum Days</label>
                            <input type="number" name="estimated_min_days" id="estimated_min_days"
                                   class="form-control" min="0" max="65535">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Maximum Days</label>
                            <input type="number" name="estimated_max_days" id="estimated_max_days"
                                   class="form-control" min="0" max="65535">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order"
                                   class="form-control" min="0" value="0" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="is_active" id="is_active" class="form-select" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary" id="saveMethodBtn">
                        Save Method
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function () {

    const modalElement = document.getElementById('methodModal');
    const methodModal = new bootstrap.Modal(modalElement);

    const storeUrl = @json(route('admin.delivery-methods.store'));

    function showMessage(message, type = 'success') {
        $('#responseMessage').html(`
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function clearErrors() {
        $('#formErrors').empty();
        $('#methodForm .form-control, #methodForm .form-select')
            .removeClass('is-invalid');

        $('#methodForm .invalid-feedback').text('');
    }

    function displayErrors(errors) {
        clearErrors();

        $.each(errors, function (field, messages) {
            const input = $('#methodForm [name="' + field + '"]');

            input.addClass('is-invalid');
            input.closest('.col-md-6, .col-md-3')
                .find('.invalid-feedback')
                .first()
                .text(messages[0]);
        });
    }

    function resetForm() {
        $('#methodForm')[0].reset();
        $('#methodId').val('');
        $('#methodForm').attr('action', storeUrl);
        $('#methodForm').data('method', 'POST');
        $('#sort_order').val(0);
        $('#is_active').val('1');
        $('#surcharge_amount').val('0');
        clearErrors();
    }

    $('#addMethodBtn').on('click', function () {
        resetForm();
        $('#methodModalTitle').text('Add Delivery Method');
        $('#saveMethodBtn').text('Save Method');
        methodModal.show();
    });

    $('#code').on('input', function () {
        this.value = this.value.toLowerCase().replace(/[^a-z0-9_-]/g, '');
    });

    $(document).on('click', '.editMethodBtn', function () {
        resetForm();

        const button = $(this);

        $('#methodId').val(button.data('id'));
        $('#name').val(button.data('name'));
        $('#code').val(button.data('code'));
        $('#method_type').val(button.data('method-type'));
        $('#surcharge_type').val(button.data('surcharge-type'));
        $('#surcharge_amount').val(button.data('surcharge-amount'));
        $('#estimated_min_days').val(button.data('min-days') ?? '');
        $('#estimated_max_days').val(button.data('max-days') ?? '');
        $('#is_active').val(String(button.data('active')));
        $('#sort_order').val(button.data('sort-order'));

        $('#methodForm').attr('action', button.data('update-url'));
        $('#methodForm').data('method', 'PUT');

        $('#methodModalTitle').text('Edit Delivery Method');
        $('#saveMethodBtn').text('Update Method');

        methodModal.show();
    });

    $('#methodForm').on('submit', function (e) {
        e.preventDefault();

        clearErrors();

        const form = $(this);
        const url = form.attr('action');
        const method = form.data('method') || 'POST';

        const button = $('#saveMethodBtn');

        button.prop('disabled', true).text('Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: form.serialize() + (method === 'PUT' ? '&_method=PUT' : ''),
            success: function (response) {
                methodModal.hide();
                showMessage(response.message);
                setTimeout(() => window.location.reload(), 700);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    displayErrors(xhr.responseJSON.errors);
                } else {
                    showMessage(
                        xhr.responseJSON?.message || 'Something went wrong.',
                        'danger'
                    );
                }
            },
            complete: function () {
                button.prop('disabled', false)
                    .text(method === 'PUT' ? 'Update Method' : 'Save Method');
            }
        });
    });

    $(document).on('click', '.deleteMethodBtn', function () {
        const url = $(this).data('url');

        if (!confirm('Are you sure you want to delete this delivery method?')) {
            return;
        }

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: @json(csrf_token()),
                _method: 'DELETE'
            },
            success: function (response) {
                showMessage(response.message);
                setTimeout(() => window.location.reload(), 700);
            },
            error: function (xhr) {
                showMessage(
                    xhr.responseJSON?.message || 'Unable to delete this method.',
                    'danger'
                );
            }
        });
    });

});
</script>
@endsection

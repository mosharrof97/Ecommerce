
@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">Free Delivery Rules</h4>
            <p class="text-muted mb-0">
                Manage global free delivery conditions for all shops.
            </p>
        </div>

        <button type="button" class="btn btn-primary" id="addRuleBtn">
            <i class="fas fa-plus me-1"></i> Add New Rule
        </button>
    </div>

    <div id="responseMessage"></div>

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Rule Name</th>
                        <th>Zone</th>
                        <th>Delivery Method</th>
                        <th>Minimum Amount</th>
                        <th>Maximum Amount</th>
                        <th>Basis</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th width="130">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rules as $key => $rule)
                        <tr>
                            <td>{{ $rules->firstItem() + $key }}</td>

                            <td>{{ $rule->name }}</td>

                            <td>
                                {{ $rule->zone?->name ?? 'All Zones' }}
                            </td>

                            <td>
                                {{ $rule->method?->name ?? 'All Methods' }}
                            </td>

                            <td>
                                {{ number_format((float) $rule->minimum_order_amount, 2) }}
                            </td>

                            <td>
                                {{ $rule->maximum_order_amount !== null
                                    ? number_format((float) $rule->maximum_order_amount, 2)
                                    : 'Unlimited' }}
                            </td>

                            <td>
                                <span class="badge bg-info">
                                    {{ ucfirst($rule->order_amount_basis) }}
                                </span>
                            </td>

                            <td>{{ $rule->priority }}</td>

                            <td>
                                @if($rule->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-warning editRuleBtn"
                                    data-rule="{{ json_encode([
                                        'id' => $rule->id,
                                        'name' => $rule->name,
                                        'zone_id' => $rule->zone_id,
                                        'method_id' => $rule->method_id,
                                        'minimum_order_amount' => $rule->minimum_order_amount,
                                        'order_amount_basis' => $rule->order_amount_basis,
                                        'maximum_order_amount' => $rule->maximum_order_amount,
                                        'starts_at' => $rule->starts_at?->format('Y-m-d\TH:i'),
                                        'ends_at' => $rule->ends_at?->format('Y-m-d\TH:i'),
                                        'priority' => $rule->priority,
                                        'is_active' => $rule->is_active,
                                    ]) }}"
                                >
                                    <i class="fas fa-edit"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger deleteRuleBtn"
                                    data-id="{{ $rule->id }}"
                                >
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                No free delivery rules found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $rules->links() }}
            </div>

        </div>
    </div>
</div>


{{-- Create / Edit Modal --}}
<div class="modal fade" id="ruleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="ruleForm">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">
                        Add Free Delivery Rule
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div id="formErrors"
                        class="alert alert-danger d-none"></div>

                    <div class="row">

                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                Rule Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="name"
                                class="form-control"
                                maxlength="150"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Delivery Zone</label>

                            <select name="zone_id" class="form-select">
                                <option value="">All Zones</option>

                                @foreach($zones as $zone)
                                    <option value="{{ $zone->id }}">
                                        {{ $zone->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Delivery Method</label>

                            <select name="method_id" class="form-select">
                                <option value="">All Methods</option>

                                @foreach($methods as $method)
                                    <option value="{{ $method->id }}">
                                        {{ $method->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Minimum Order Amount
                            </label>

                            <input type="number"
                                name="minimum_order_amount"
                                class="form-control"
                                min="0"
                                step="0.01"
                                value="0"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Maximum Order Amount
                            </label>

                            <input type="number"
                                name="maximum_order_amount"
                                class="form-control"
                                min="0"
                                step="0.01"
                                placeholder="Leave empty for unlimited">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Order Amount Basis
                            </label>

                            <select name="order_amount_basis"
                                class="form-select" required>
                                <option value="subtotal">Subtotal</option>
                                <option value="total">Total</option>
                                <option value="payable">Payable Amount</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>

                            <input type="number"
                                name="priority"
                                class="form-control"
                                min="0"
                                value="0"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Starts At</label>

                            <input type="datetime-local"
                                name="starts_at"
                                class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ends At</label>

                            <input type="datetime-local"
                                name="ends_at"
                                class="form-control">
                        </div>

                        <div class="col-md-12 mb-3">
                            <input type="hidden" name="is_active" value="0">

                            <div class="form-check form-switch">
                                <input type="checkbox"
                                    name="is_active"
                                    value="1"
                                    class="form-check-input"
                                    id="isActive"
                                    checked>

                                <label class="form-check-label"
                                    for="isActive">
                                    Active
                                </label>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                        class="btn btn-primary"
                        id="saveRuleBtn">
                        Save Rule
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection


{{-- @push('scripts') --}}
@section('js')
<script>
$(document).ready(function () {

    const modalElement = document.getElementById('ruleModal');
    const ruleModal = new bootstrap.Modal(modalElement);

    let editingId = null;

    const storeUrl = "{{ route('admin.free-delivery-rules.store') }}";
    const updateUrl = "{{ url('admin/free-delivery-rules') }}";

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function showMessage(message, type = 'success') {
        $('#responseMessage').html(`
            <div class="alert alert-${type} alert-dismissible fade show">
                ${$('<div>').text(message).html()}
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        `);

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function showErrors(errors) {
        let html = '';

        $.each(errors, function (field, messages) {
            messages.forEach(function (message) {
                html += `<div>${$('<div>').text(message).html()}</div>`;
            });
        });

        $('#formErrors').removeClass('d-none').html(html);
    }

    function resetForm() {
        editingId = null;

        $('#ruleForm')[0].reset();

        $('#ruleForm input[name="_method"]').remove();

        $('#formErrors').addClass('d-none').empty();

        $('#modalTitle').text('Add Free Delivery Rule');

        $('#saveRuleBtn').text('Save Rule');

        $('#isActive').prop('checked', true);
    }

    $('#addRuleBtn').on('click', function () {
        resetForm();
        ruleModal.show();
    });

    $('.editRuleBtn').on('click', function () {
        resetForm();

        const rule = JSON.parse($(this).attr('data-rule'));

        editingId = rule.id;

        $('#modalTitle').text('Edit Free Delivery Rule');

        $('#saveRuleBtn').text('Update Rule');

        $.each(rule, function (key, value) {
            const field = $('#ruleForm [name="' + key + '"]');

            if (field.length && key !== 'is_active') {
                field.val(value ?? '');
            }
        });

        $('#isActive').prop('checked', Boolean(rule.is_active));

        ruleModal.show();
    });

    $('#ruleForm').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        let url = storeUrl;
        let data = formData;

        if (editingId) {
            url = updateUrl + '/' + editingId;
            data += '&_method=PUT';
        }

        $('#saveRuleBtn').prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: data,

            success: function (response) {
                ruleModal.hide();

                showMessage(response.message);

                setTimeout(function () {
                    window.location.reload();
                }, 800);
            },

            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON.errors) {
                    showErrors(xhr.responseJSON.errors);
                } else {
                    showMessage(
                        xhr.responseJSON?.message || 'Something went wrong.',
                        'danger'
                    );
                }
            },

            complete: function () {
                $('#saveRuleBtn').prop('disabled', false);
            }
        });
    });

    $('.deleteRuleBtn').on('click', function () {
        const id = $(this).data('id');

        if (!confirm('Are you sure you want to delete this rule?')) {
            return;
        }

        $.ajax({
            url: updateUrl + '/' + id,
            type: 'POST',
            data: {
                _method: 'DELETE'
            },

            success: function (response) {
                showMessage(response.message);

                setTimeout(function () {
                    window.location.reload();
                }, 800);
            },

            error: function (xhr) {
                showMessage(
                    xhr.responseJSON?.message || 'Unable to delete this rule.',
                    'danger'
                );
            }
        });
    });

});
</script>
{{-- @endpush --}}

@endsection


@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="mb-1">Delivery Rate Rules</h4>
            <p class="text-muted mb-0">
                Configure global delivery charges by zone, method and weight.
            </p>
        </div>

        <button type="button" class="btn btn-primary" id="addRuleBtn">
            <i class="fas fa-plus me-1"></i> Add Rate Rule
        </button>
    </div>

    <div id="responseMessage"></div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Rule Name</th>
                            <th>Zone</th>
                            <th>Method</th>
                            <th>Calculation</th>
                            <th>Base Charge</th>
                            <th>Weight Range</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rateRules as $key => $rule)
                            <tr>
                                <td>{{ $rateRules->firstItem() + $key }}</td>

                                <td class="fw-semibold">
                                    {{ $rule->name }}
                                </td>

                                <td>
                                    {{ $rule->zone?->name ?? 'All Zones' }}
                                </td>

                                <td>
                                    {{ $rule->method?->name ?? 'All Methods' }}
                                </td>

                                <td>
                                    @if($rule->calculation_type === 'flat')
                                        <span class="badge bg-info text-dark">Flat</span>
                                    @else
                                        <span class="badge bg-primary">Weight Based</span>
                                    @endif
                                </td>

                                <td>
                                    ৳{{ number_format((float) $rule->base_charge, 2) }}
                                </td>

                                <td>
                                    @if($rule->calculation_type === 'weight')
                                        {{ number_format((float) $rule->min_weight, 3) }}
                                        -
                                        {{ $rule->max_weight !== null ? number_format((float) $rule->max_weight, 3) : '∞' }}
                                        kg
                                    @else
                                        <span class="text-muted">Not applicable</span>
                                    @endif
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
                                        class="btn btn-sm btn-outline-primary editRuleBtn"
                                        data-id="{{ $rule->id }}"
                                        data-name="{{ $rule->name }}"
                                        data-zone-id="{{ $rule->zone_id }}"
                                        data-method-id="{{ $rule->method_id }}"
                                        data-calculation-type="{{ $rule->calculation_type }}"
                                        data-min-weight="{{ $rule->min_weight }}"
                                        data-max-weight="{{ $rule->max_weight }}"
                                        data-base-charge="{{ $rule->base_charge }}"
                                        data-included-weight="{{ $rule->included_weight }}"
                                        data-additional-weight-unit="{{ $rule->additional_weight_unit }}"
                                        data-additional-weight-charge="{{ $rule->additional_weight_charge }}"
                                        data-priority="{{ $rule->priority }}"
                                        data-active="{{ $rule->is_active ? 1 : 0 }}"
                                        data-update-url="{{ route('admin.delivery-rate-rules.update', $rule->id) }}"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger deleteRuleBtn"
                                        data-url="{{ route('admin.delivery-rate-rules.destroy', $rule->id) }}"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    No delivery rate rules found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $rateRules->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Create / Edit Modal --}}
<div class="modal fade" id="rateRuleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <form id="rateRuleForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="rateRuleModalTitle">
                        Add Delivery Rate Rule
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="formErrors"></div>

                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label">Rule Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                   class="form-control" maxlength="150" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Delivery Zone</label>
                            <select name="zone_id" id="zone_id" class="form-select">
                                <option value="">All Zones (Global)</option>
                                @foreach($zones as $zone)
                                    <option value="{{ $zone->id }}">
                                        {{ $zone->name }}
                                        @if(!$zone->is_active) (Inactive) @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Leave empty to apply to all zones.</div>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Delivery Method</label>
                            <select name="method_id" id="method_id" class="form-select">
                                <option value="">All Methods (Global)</option>
                                @foreach($methods as $method)
                                    <option value="{{ $method->id }}">
                                        {{ $method->name }}
                                        @if(!$method->is_active) (Inactive) @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Leave empty to apply to all methods.</div>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Calculation Type <span class="text-danger">*</span></label>
                            <select name="calculation_type" id="calculation_type"
                                    class="form-select" required>
                                <option value="flat">Flat Rate</option>
                                <option value="weight">Weight Based</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Base Charge (৳) <span class="text-danger">*</span></label>
                            <input type="number" name="base_charge" id="base_charge"
                                   class="form-control" min="0" step="0.01" value="0" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-12 weightFields d-none">
                            <hr>
                            <h6 class="mb-3">Weight Based Calculation</h6>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Minimum Weight (KG)</label>
                                    <input type="number" name="min_weight" id="min_weight"
                                           class="form-control" min="0" step="0.001" value="0">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Maximum Weight (KG)</label>
                                    <input type="number" name="max_weight" id="max_weight"
                                           class="form-control" min="0" step="0.001"
                                           placeholder="Unlimited">
                                    <div class="form-text">Empty means no maximum weight.</div>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Included Weight (KG)</label>
                                    <input type="number" name="included_weight" id="included_weight"
                                           class="form-control" min="0.001" step="0.001" value="1">
                                    <div class="form-text">Weight included in the base charge.</div>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Additional Weight Unit (KG)</label>
                                    <input type="number" name="additional_weight_unit"
                                           id="additional_weight_unit"
                                           class="form-control" min="0.001"
                                           step="0.001" value="1">
                                    <div class="form-text">
                                        Extra charge unit. Example: 1 KG.
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Additional Weight Charge (৳)</label>
                                    <input type="number" name="additional_weight_charge"
                                           id="additional_weight_charge"
                                           class="form-control" min="0"
                                           step="0.01" value="0">
                                    <div class="form-text">
                                        Charge for each additional weight unit.
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Priority</label>
                            <input type="number" name="priority" id="priority"
                                   class="form-control" min="0" value="0" required>
                            <div class="form-text">
                                Higher priority rules are ordered first.
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="is_active" id="is_active"
                                    class="form-select" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-12">
                            <div class="alert alert-light border mb-0">
                                <strong>Note:</strong>
                                All Zones / All Methods means the rule can match
                                any zone or delivery method, respectively.
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" id="saveRuleBtn">
                        Save Rule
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

    const modal = new bootstrap.Modal(
        document.getElementById('rateRuleModal')
    );

    const storeUrl = @json(route('admin.delivery-rate-rules.store'));

    function showMessage(message, type = 'success') {
        const alert = $('<div>', {
            class: `alert alert-${type} alert-dismissible fade show`,
            role: 'alert'
        });

        alert.append(document.createTextNode(message));

        alert.append(
            $('<button>', {
                type: 'button',
                class: 'btn-close',
                'data-bs-dismiss': 'alert'
            })
        );

        $('#responseMessage').empty().append(alert);

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function clearErrors() {
        $('#formErrors').empty();

        $('#rateRuleForm .form-control, #rateRuleForm .form-select')
            .removeClass('is-invalid');

        $('#rateRuleForm .invalid-feedback').text('');
    }

    function displayErrors(errors) {
        clearErrors();

        $.each(errors, function (field, messages) {
            const input = $('#rateRuleForm [name="' + field + '"]');

            input.addClass('is-invalid');

            input.closest('.col-md-4, .col-md-6, .col-md-12')
                .find('.invalid-feedback')
                .first()
                .text(messages[0]);
        });
    }

    function toggleWeightFields() {
        const isWeight = $('#calculation_type').val() === 'weight';

        $('.weightFields').toggleClass('d-none', !isWeight);

        $('#min_weight, #included_weight, #additional_weight_unit, #additional_weight_charge')
            .prop('disabled', !isWeight);

        $('#max_weight').prop('disabled', !isWeight);
    }

    function resetForm() {
        $('#rateRuleForm')[0].reset();

        $('#rateRuleForm').attr('action', storeUrl);
        $('#rateRuleForm').data('method', 'POST');

        $('#zone_id').val('');
        $('#method_id').val('');
        $('#calculation_type').val('flat');
        $('#min_weight').val('0');
        $('#base_charge').val('0');
        $('#included_weight').val('1');
        $('#additional_weight_unit').val('1');
        $('#additional_weight_charge').val('0');
        $('#priority').val('0');
        $('#is_active').val('1');

        clearErrors();
        toggleWeightFields();
    }

    $('#calculation_type').on('change', toggleWeightFields);

    $('#addRuleBtn').on('click', function () {
        resetForm();

        $('#rateRuleModalTitle').text('Add Delivery Rate Rule');
        $('#saveRuleBtn').text('Save Rule');

        modal.show();
    });

    $(document).on('click', '.editRuleBtn', function () {
        resetForm();

        const button = $(this);

        $('#name').val(button.data('name'));
        $('#zone_id').val(button.data('zone-id') ?? '');
        $('#method_id').val(button.data('method-id') ?? '');
        $('#calculation_type').val(button.data('calculation-type'));
        $('#min_weight').val(button.data('min-weight'));
        $('#max_weight').val(button.data('max-weight') ?? '');
        $('#base_charge').val(button.data('base-charge'));
        $('#included_weight').val(button.data('included-weight'));
        $('#additional_weight_unit').val(button.data('additional-weight-unit'));
        $('#additional_weight_charge').val(button.data('additional-weight-charge'));
        $('#priority').val(button.data('priority'));
        $('#is_active').val(String(button.data('active')));

        $('#rateRuleForm').attr('action', button.data('update-url'));
        $('#rateRuleForm').data('method', 'PUT');

        toggleWeightFields();

        $('#rateRuleModalTitle').text('Edit Delivery Rate Rule');
        $('#saveRuleBtn').text('Update Rule');

        modal.show();
    });

    $('#rateRuleForm').on('submit', function (e) {
        e.preventDefault();

        clearErrors();

        const form = $(this);
        const method = form.data('method') || 'POST';
        const button = $('#saveRuleBtn');

        button.prop('disabled', true).text('Saving...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize() +
                (method === 'PUT' ? '&_method=PUT' : ''),

            success: function (response) {
                modal.hide();
                showMessage(response.message);

                setTimeout(function () {
                    window.location.reload();
                }, 700);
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
                    .text(method === 'PUT' ? 'Update Rule' : 'Save Rule');
            }
        });
    });

    $(document).on('click', '.deleteRuleBtn', function () {
        const url = $(this).data('url');

        if (!confirm('Are you sure you want to delete this rate rule?')) {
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

                setTimeout(function () {
                    window.location.reload();
                }, 700);
            },

            error: function (xhr) {
                showMessage(
                    xhr.responseJSON?.message || 'Unable to delete this rate rule.',
                    'danger'
                );
            }
        });
    });

    toggleWeightFields();
});
</script>
@endsection

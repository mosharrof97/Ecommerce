@extends('admin.layouts.admin')

@section('title', 'Delivery Settings')

@section('content')

<div class="alert alert-info border-0 shadow-sm mb-4">
    <div class="d-flex align-items-start gap-3">

        <i class="bi bi-globe2 fs-4"></i>

        <div>
            <h6 class="fw-bold mb-1">
                Global Delivery Configuration
            </h6>

            <p class="mb-0 small">
                These delivery settings apply to all shops.
                Changes made here will be shared across the entire platform.
            </p>
        </div>

    </div>
</div>

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Delivery Settings</h4>
            <p class="text-muted mb-0">
                Manage global delivery configuration shared by all shops.
            </p>
        </div>

        <button type="button"
                class="btn btn-primary"
                id="saveSettings">
            <i class="bi bi-save me-1"></i>
            Save Settings
        </button>
    </div>

    <form id="deliverySettingsForm">

        @csrf
        @method('PUT')

        {{-- Main Delivery Status --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="fw-bold mb-1">
                            Delivery System
                        </h5>

                        <p class="text-muted mb-0">
                            Enable or disable the complete delivery system.
                        </p>
                    </div>

                    <div class="form-check form-switch">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            id="is_enabled"
                            name="is_enabled"
                            value="1"
                            @checked($settings?->is_enabled ?? true)
                            style="width: 3rem; height: 1.5rem;"
                        >
                    </div>

                </div>
            </div>
        </div>

        {{-- Delivery Features --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    Delivery Methods & Features
                </h5>

                <small class="text-muted">
                    Enable the delivery methods you want to use.
                </small>
            </div>

            <div class="card-body p-4">

                <div class="row g-4">

                    {{-- Simple Delivery --}}
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex justify-content-between">

                                <div>
                                    <h6 class="fw-bold">
                                        Simple Delivery
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Inside Dhaka and Outside Dhaka.
                                    </p>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input feature-toggle"
                                        type="checkbox"
                                        id="simple_enabled"
                                        name="simple_enabled"
                                        value="1"
                                        @checked($settings?->simple_enabled ?? true)
                                    >
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Location Based --}}
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex justify-content-between">

                                <div>
                                    <h6 class="fw-bold">
                                        Location Based Delivery
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        District, City and Area based charges.
                                    </p>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input feature-toggle"
                                        type="checkbox"
                                        id="location_enabled"
                                        name="location_enabled"
                                        value="1"
                                        @checked($settings?->location_enabled ?? false)
                                    >
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Weight Based --}}
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex justify-content-between">

                                <div>
                                    <h6 class="fw-bold">
                                        Weight Based Delivery
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Calculate charges using total cart weight.
                                    </p>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input feature-toggle"
                                        type="checkbox"
                                        id="weight_enabled"
                                        name="weight_enabled"
                                        value="1"
                                        @checked($settings?->weight_enabled ?? false)
                                    >
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Express Delivery --}}
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex justify-content-between">

                                <div>
                                    <h6 class="fw-bold">
                                        Express Delivery
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Standard, Express and Same Day delivery.
                                    </p>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input feature-toggle"
                                        type="checkbox"
                                        id="express_enabled"
                                        name="express_enabled"
                                        value="1"
                                        @checked($settings?->express_enabled ?? false)
                                    >
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Free Delivery --}}
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="d-flex justify-content-between">

                                <div>
                                    <h6 class="fw-bold">
                                        Free Delivery
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Free delivery based on minimum order.
                                    </p>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input feature-toggle"
                                        type="checkbox"
                                        id="free_delivery_enabled"
                                        name="free_delivery_enabled"
                                        value="1"
                                        @checked($settings?->free_delivery_enabled ?? false)
                                    >
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Calculation Settings --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    Calculation Settings
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Charge Combination
                        </label>

                        <select
                            name="charge_combination"
                            id="charge_combination"
                            class="form-select"
                        >
                            <option
                                value="additive"
                                @selected(($settings?->charge_combination ?? 'additive') === 'additive')
                            >
                                Additive (Add all applicable charges)
                            </option>

                            <option
                                value="highest"
                                @selected(($settings?->charge_combination ?? 'additive') === 'highest')
                            >
                                Highest (Take highest applicable charge)
                            </option>
                        </select>

                        <small class="text-muted">
                            Select how multiple delivery charges will be combined.
                        </small>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Currency
                        </label>

                        <select
                            name="currency"
                            id="currency"
                            class="form-select"
                        >
                            <option
                                value="BDT"
                                @selected(($settings?->currency ?? 'BDT') === 'BDT')
                            >
                                BDT (৳ Bangladeshi Taka)
                            </option>
                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Free Delivery Calculation Basis
                        </label>

                        <select
                            name="free_delivery_basis"
                            id="free_delivery_basis"
                            class="form-select"
                        >
                            <option
                                value="subtotal"
                                @selected(($settings?->free_delivery_basis ?? 'subtotal') === 'subtotal')
                            >
                                Product Subtotal
                            </option>

                            <option
                                value="total"
                                @selected(($settings?->free_delivery_basis ?? 'subtotal') === 'total')
                            >
                                Order Total
                            </option>
                        </select>

                        <small class="text-muted">
                            Determines which amount is checked against
                            the free delivery minimum.
                        </small>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold d-block">
                            Express Free Delivery
                        </label>

                        <div class="form-check form-switch mt-2">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="express_free_delivery"
                                name="express_free_delivery"
                                value="1"
                                @checked($settings?->express_free_delivery ?? false)
                            >

                            <label
                                class="form-check-label"
                                for="express_free_delivery"
                            >
                                Allow free delivery on Express orders
                            </label>

                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- Bottom Save Button --}}
        <div class="d-flex justify-content-end mb-4">

            <button
                type="button"
                class="btn btn-primary px-4"
                id="saveSettingsBottom"
            >
                <i class="bi bi-save me-1"></i>
                Save Changes
            </button>

        </div>

    </form>

</div>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(function () {

        const form = $('#deliverySettingsForm');
        const saveButtons = $('#saveSettings, #saveSettingsBottom');

        const updateUrl = @json(route('admin.delivery-settings.update'));

        function notifySuccess(message) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: message,
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                alert(message);
            }
        }

        function notifyError(message) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message
                });
            } else {
                alert(message);
            }
        }

        function collectSettings() {

            const data = {};

            form.find('input[type="checkbox"]').each(function () {
                data[this.name] = $(this).is(':checked') ? 1 : 0;
            });

            data.charge_combination = $('#charge_combination').val();
            data.currency = $('#currency').val();
            data.free_delivery_basis = $('#free_delivery_basis').val();

            return data;
        }

        function clearErrors() {
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').remove();
        }

        function showValidationErrors(errors) {

            $.each(errors, function (field, messages) {

                const input = form.find('[name="' + field + '"]');

                if (!input.length) {
                    return;
                }

                input.addClass('is-invalid');

                const message = $('<div>', {
                    class: 'invalid-feedback',
                    text: messages[0]
                });

                if (input.is(':checkbox')) {
                    input.closest('.form-check').append(message);
                } else {
                    input.after(message);
                }
            });
        }

        function saveSettings() {

            if (saveButtons.prop('disabled')) {
                return;
            }

            clearErrors();

            saveButtons.prop('disabled', true);

            saveButtons.each(function () {
                $(this).data('original-html', $(this).html());

                $(this).html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> Saving...'
                );
            });

            $.ajax({
                url: updateUrl,
                type: 'POST',

                data: {
                    ...collectSettings(),
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    _method: 'PUT'
                },

                dataType: 'json',

                success: function (response) {

                    if (response.success) {
                        notifySuccess(response.message);
                    } else {
                        notifyError(response.message || 'Something went wrong.');
                    }
                },

                error: function (xhr) {

                    if (xhr.status === 422) {

                        const response = xhr.responseJSON;

                        showValidationErrors(response.errors || {});

                        notifyError(
                            response.message || 'Please check your form.'
                        );

                        return;
                    }

                    if (xhr.status === 419) {
                        notifyError('Session expired. Please refresh the page.');
                        return;
                    }

                    if (xhr.status === 401 || xhr.status === 403) {
                        notifyError('You are not authorized to perform this action.');
                        return;
                    }

                    notifyError(
                        xhr.responseJSON?.message ||
                        'Unable to save delivery settings.'
                    );
                },

                complete: function () {

                    saveButtons.prop('disabled', false);

                    saveButtons.each(function () {
                        $(this).html($(this).data('original-html'));
                    });
                }
            });
        }

        $('#saveSettings, #saveSettingsBottom').on('click', function () {
            saveSettings();
        });

    });
</script>
@endsection


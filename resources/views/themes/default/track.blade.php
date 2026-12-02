@extends('themes.default.layouts.master')
@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-color: #f8f9fa;
            color: #212529;
            overflow-x: hidden;
        }
        .btn-orange {
            background-color: #ff4500;
            color: white;
            white-space: nowrap;
        }
        .btn-orange:hover {
            background-color: #e03d00;
            color: white;
        }
        .text-orange {
            color: #ff4500 !important;
        }
        .bg-orange {
            background-color: #ff4500 !important;
        }
        .bg-orange-light {
            background-color: #fff2ee;
        }

        /* --- রেসপন্সিভ প্রোগ্রেস বার স্টাইল --- */
        .tracking-step-wrapper {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0;
            width: 100%;
        }
        /* ব্যাকগ্রাউন্ডের গ্রে কালার লাইন */
        .tracking-step-wrapper::before {
            content: '';
            position: absolute;
            top: 35%;
            left: 5%;
            right: 5%;
            height: 4px;
            background-color: #e9ecef;
            transform: translateY(-50%);
            z-index: 1;
        }
        .tracking-step {
            position: relative;
            z-index: 2;
            text-align: center;
            background-color: #fff;
            padding: 0 4px;
            flex: 1;
        }
        .step-icon {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 13px;
            border-radius: 50%;
        }
        .step-text {
            font-size: 11px;
        }

        /* ট্যাবলেটের জন্য ফন্ট সাইজ এডজাস্টমেন্ট */
        @media (min-width: 768px) {
            .step-icon {
                width: 38px;
                height: 38px;
                font-size: 14px;
            }
            .step-text {
                font-size: 13px;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container py-4 py-md-5" style="max-width: 850px;">
        
        <!-- Heading Section -->
        <div class="text-center mb-4 mb-md-5">
            <h1 class="fw-bold fs-3 fs-md-2">Track Your Order</h1>
            <p class="text-muted small fs-md-6">Enter your order ID to see the latest status of your delivery.</p>
        </div>

        <!-- Search Form (Responsive: Mobile-এ নিচে নিচে এবং Desktop-এ পাশাপাশি থাকবে) -->
        <form action="{{ route('order.track.result') }}" method="POST" class="d-flex flex-column flex-sm-row gap-2 mb-4 mb-md-5">
            @csrf
            <input type="text" name="invoice" value="{{ old('invoice', isset($order) ? $order->invoice : '') }}" placeholder="ORD-4KFJ68X6" required
                class="form-control form-control-lg rounded-pill px-4 fs-6">
            <button type="submit" class="btn btn-orange btn-lg rounded-pill px-4 px-md-5 fw-medium">
                Track Order
            </button>
        </form>

        <!-- Error Message -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Order Result Section -->
        <div style="min-height: 200px;">        
            @isset($order)
                <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
                        <div>
                            <span class="text-muted small">Order ID</span>
                            <h3 class="fw-bold text-orange mb-0 fs-5 fs-md-4">#{{ $order->invoice }}</h3>
                        </div>
                        <span class="badge bg-orange-light text-orange px-3 py-2 rounded-pill text-capitalize fw-semibold">
                            {{ $order->status }}
                        </span>
                    </div>

                    <!-- Step Progress Bar with Connected Line -->
                    <div class="table-responsive overflow-x-auto pb-2">
                        <div class="tracking-step-wrapper" style="min-width: 450px;">
                            
                            <!-- Step 1: Order Placed -->
                            <div class="tracking-step">
                                <div class="step-icon bg-orange text-white shadow-sm">✓</div>
                                <div class="text-dark mt-2 fw-medium step-text">Order Placed</div>
                            </div>

                            <!-- Step 2: Confirmed -->
                            <div class="tracking-step">
                                <div class="step-icon {{ in_array($order->status, ['processing', 'delivered', 'completed']) ? 'bg-orange text-white' : 'bg-secondary bg-opacity-25 text-secondary' }}">2</div>
                                <div class="text-muted mt-2 step-text">Confirmed</div>
                            </div>

                            <!-- Step 3: Processing -->
                            <div class="tracking-step">
                                <div class="step-icon {{ in_array($order->status, ['processing', 'delivered', 'completed']) ? 'bg-orange text-white' : 'bg-secondary bg-opacity-25 text-secondary' }}">3</div>
                                <div class="text-muted mt-2 step-text">Processing</div>
                            </div>

                            <!-- Step 4: Ready to Ship -->
                            <div class="tracking-step">
                                <div class="step-icon {{ $order->status == 'delivered' ? 'bg-orange text-white' : 'bg-secondary bg-opacity-25 text-secondary' }}">4</div>
                                <div class="text-muted mt-2 step-text">Ready to Ship</div>
                            </div>

                            <!-- Step 5: On the Way -->
                            <div class="tracking-step">
                                <div class="step-icon {{ $order->status == 'delivered' ? 'bg-orange text-white' : 'bg-secondary bg-opacity-25 text-secondary' }}">5</div>
                                <div class="text-muted mt-2 step-text">On the Way</div>
                            </div>

                            <!-- Step 6: Delivered -->
                            <div class="tracking-step">
                                <div class="step-icon {{ $order->status == 'delivered' ? 'bg-orange text-white' : 'bg-secondary bg-opacity-25 text-secondary' }}">6</div>
                                <div class="text-muted mt-2 step-text">Delivered</div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Summary & Details Grid (Mobile-এ নিচে নিচে এবং Desktop-এ পাশাপাশি থাকবে) -->
                <div class="row g-4">
                    
                    <!-- Order Summary -->
                    <div class="col-12 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100">
                            <h5 class="fw-bold mb-3 fs-6 fs-md-5">Order Summary</h5>
                            
                            <div class="d-flex align-items-center justify-content-between pb-3 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted small flex-shrink-0" style="width: 45px; height: 45px;">
                                        Img
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold fs-6">গুড় (Product Name)</h6>
                                        <small class="text-muted" style="font-size: 11px;">Default · Qty: 1</small>
                                    </div>
                                </div>
                                <span class="fw-bold text-orange fs-6">৳{{ $order->total_amount }}</span>
                            </div>

                            <div class="mt-3 small">
                                <div class="d-flex justify-content-between text-muted mb-2">
                                    <span>Sub total</span>
                                    <span>৳{{ $order->total_amount }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-muted mb-2">
                                    <span>Discount</span>
                                    <span>৳{{ $order->discount_amount }}</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold text-dark fs-6 pt-2 border-top">
                                    <span>Total</span>
                                    <span class="text-orange">৳{{ $order->total_amount - $order->discount_amount }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Details -->
                    <div class="col-12 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100">
                            <h5 class="fw-bold mb-3 fs-6 fs-md-5">Delivery Details</h5>
                            
                            <div class="small text-muted">
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Order Date</span>
                                    <span class="fw-medium text-dark">{{ $order->order_date ? date('Nov d, Y', strtotime($order->order_date)) : $order->created_at->format('Nov d, Y') }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Payment Method</span>
                                    <span class="fw-medium text-dark">{{ $order->payment_method ?? 'Cash on Delivery' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span>Delivery Method</span>
                                    <span class="fw-medium text-dark">{{ $order->shipping_method ?? 'Standard Delivery' }}</span>
                                </div>

                                <div class="pt-3">
                                    <span class="text-muted d-block mb-1">Shipping To</span>
                                    <p class="fw-semibold text-dark mb-1">{{ $order->shipping_name }} · {{ $order->shipping_phone }}</p>
                                    <p class="text-muted mb-0" style="font-size: 0.85rem;">{{ $order->shipping_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endisset
        </div>

    </div>
@endsection

@section('js')
<script src="{{ asset('assets/js/toastr.min.js') }}"></script>

@endsection
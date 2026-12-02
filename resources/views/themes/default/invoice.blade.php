@php
    /*
    |--------------------------------------------------------------------------
    | Invoice Data Preparation
    |--------------------------------------------------------------------------
    */

    $items = $order->details ?? collect();

    $invoice = $order->invoice ?? 'MM-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);

    $invoiceDate = $order->order_date
        ? \Carbon\Carbon::parse($order->order_date)->format('d M Y, h:i A')
        : $order->created_at?->format('d M Y, h:i A');

    $subtotal = 0;

    foreach ($items as $item) {
        $price = (float) ($item->price ?? 0);
        $quantity = (int) ($item->quantity ?? 1);

        $subtotal += $price * $quantity;
    }

    $discount = (float) ($order->discount_amount ?? 0);

    $deliveryCharge = (float) ($order->shipping_charge ?? ($order->shipping_amount ?? 0));

    // Prefer the saved order total as the final payable amount.
    $grandTotal = (float) ($order->total_amount ?? $subtotal - $discount + $deliveryCharge);

    $paymentMethod = strtoupper(str_replace('_', ' ', $order->payment_method ?? 'COD'));

    $paymentStatus = $order->payment_status ?? 'pending';

    $status = $order->status ?? 'pending';

    $statusLabels = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'confirmed' => 'Confirmed',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    $statusColors = [
        'pending' => 'status-pending',
        'processing' => 'status-processing',
        'confirmed' => 'status-confirmed',
        'shipped' => 'status-shipped',
        'delivered' => 'status-delivered',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled',
    ];

    $statusLabel = $statusLabels[strtolower($status)] ?? ucfirst($status);
    $statusClass = $statusColors[strtolower($status)] ?? 'status-pending';

    $customerName = $order->shipping_name ?? ($order->customer?->name ?? 'N/A');

    $customerPhone = $order->shipping_phone ?? ($order->customer?->phone ?? 'N/A');

    $customerAddress = $order->shipping_address ?? ($order->customer?->address ?? 'N/A');

    $storeName = config('app.name', 'Mukta Mart');
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice {{ $invoice }} | Mukta Mart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #0f172a;
            --primary-light: #eff6ff;
            --text: #334155;
            --muted: #64748b;
            --border: #e2e8f0;
            --background: #f1f5f9;
            --success: #15803d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 15px;
            background: var(--background);
            color: var(--text);
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        .invoice-wrapper {
            max-width: 900px;
            margin: auto;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .action-bar a,
        .action-bar button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-back {
            background: white;
            color: var(--text);
            border: 1px solid var(--border) !important;
        }

        .btn-print {
            background: var(--primary);
            color: white;
        }

        .invoice-card {
            background: white;
            border-radius: 14px;
            padding: 55px;
            box-shadow: 0 10px 35px rgba(15, 23, 42, .06);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 2px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 55px;
            height: 55px;
            object-fit: contain;
            border-radius: 10px;
        }

        .brand-name {
            font-size: 25px;
            font-weight: 800;
            color: var(--primary-dark);
            letter-spacing: -.8px;
        }

        .brand-tagline {
            font-size: 11px;
            color: var(--muted);
        }

        .invoice-title {
            font-size: 34px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: 1px;
            margin: 0;
        }

        .invoice-subtitle {
            text-align: right;
            color: var(--muted);
            font-size: 12px;
        }

        .meta-section {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
        }

        .meta-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .meta-label {
            font-size: 11px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 600;
        }

        .meta-value {
            font-size: 14px;
            color: var(--primary-dark);
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-confirmed {
            background: #dcfce7;
            color: #166534;
        }

        .status-shipped {
            background: #e0e7ff;
            color: #3730a3;
        }

        .status-delivered,
        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .address-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 35px;
            padding: 30px 0;
        }

        .section-heading {
            color: var(--primary-dark);
            font-size: 13px;
            font-weight: 800;
            margin: 0 0 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .address-content {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        .address-content strong {
            color: var(--primary-dark);
            font-size: 14px;
        }

        .store-details {
            text-align: right;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            margin-bottom: 25px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .invoice-table thead {
            background: #f8fafc;
        }

        .invoice-table th {
            padding: 13px 12px;
            color: var(--primary-dark);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .invoice-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text);
            vertical-align: top;
        }

        .invoice-table tbody tr:last-child td {
            border-bottom: 1px solid var(--border);
        }

        .product-name {
            color: var(--primary-dark);
            font-weight: 700;
        }

        .product-description {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .totals-section {
            display: flex;
            justify-content: flex-end;
        }

        .totals-box {
            width: 320px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 9px 0;
            font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
        }

        .total-row .label {
            color: var(--muted);
        }

        .total-row .value {
            color: var(--primary-dark);
            font-weight: 700;
            text-align: right;
        }

        .grand-total {
            background: var(--primary-light);
            border-radius: 8px;
            padding: 15px;
            margin-top: 12px;
        }

        .grand-total .label {
            color: var(--primary-dark);
            font-size: 14px;
            font-weight: 800;
        }

        .grand-total .value {
            color: var(--primary);
            font-size: 22px;
            font-weight: 800;
        }

        .payment-box {
            background: #f0fdf4;
            border: 1px dashed #86efac;
            border-radius: 10px;
            padding: 16px;
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .payment-title {
            color: #166534;
            font-weight: 800;
            font-size: 13px;
        }

        .payment-description {
            color: #4b5563;
            font-size: 11px;
            margin-top: 3px;
        }

        .payment-method {
            color: #166534;
            font-weight: 800;
            font-size: 13px;
            text-align: right;
        }

        .note-box {
            margin-top: 22px;
            padding: 14px;
            background: #f8fafc;
            border-radius: 8px;
            border-left: 3px solid var(--primary);
        }

        .note-title {
            font-size: 12px;
            font-weight: 800;
            color: var(--primary-dark);
            margin-bottom: 4px;
        }

        .note-content {
            font-size: 12px;
            color: var(--muted);
            overflow-wrap: anywhere;
        }

        .invoice-footer {
            border-top: 1px solid var(--border);
            margin-top: 40px;
            padding-top: 22px;
            text-align: center;
        }

        .thank-you {
            color: var(--primary-dark);
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .footer-text {
            color: var(--muted);
            font-size: 11px;
        }

        .footer-contact {
            margin-top: 12px;
            font-size: 11px;
            color: var(--muted);
        }

        @media(max-width: 600px) {
            body {
                padding: 15px 8px;
            }

            .invoice-card {
                padding: 22px 15px;
                border-radius: 8px;
            }

            .invoice-header {
                align-items: flex-start;
            }

            .brand-name {
                font-size: 18px;
            }

            .brand-logo {
                width: 42px;
                height: 42px;
            }

            .invoice-title {
                font-size: 24px;
            }

            .address-section {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .store-details {
                text-align: left;
            }

            .totals-box {
                width: 100%;
            }

            .payment-box {
                align-items: flex-start;
                flex-direction: column;
            }

            .payment-method {
                text-align: left;
            }
        }

        @page {
            size: A4;
            margin: 12mm;
        }

        @media print {
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .invoice-wrapper {
                max-width: 100%;
                margin: 0;
            }

            .invoice-card {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0;
                padding: 0 !important;
            }

            .table-wrapper {
                overflow: visible;
            }

            .invoice-table {
                min-width: 100%;
            }

            .invoice-table tr {
                page-break-inside: avoid;
            }

            .address-section,
            .totals-section,
            .payment-box,
            .note-box {
                page-break-inside: avoid;
            }

            a {
                color: inherit !important;
                text-decoration: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="invoice-wrapper">

        {{-- Action Buttons --}}
        <div class="action-bar no-print">

            <a href="{{ url('/') }}" class="btn-back">
                ← Back to Home
            </a>

            <div>
                <form action="{{ route('order.track.result') }}" method="post">
                    @csrf
                    <input type="hidden" name="invoice" value="{{ $order->invoice }}">
                    <button type="submit" class="btn-print">Order Tracking</button>
                </form>

                {{-- <button type="button" onclick="window.print()" class="btn-print">
                🖨 Print / Save PDF
            </button> --}}
            </div>

        </div>

        {{-- Invoice --}}
        <main class="invoice-card">

            {{-- Header --}}
            <header class="invoice-header">

                <div class="brand">

                    {{-- Replace with your actual logo path --}}
                    <img src="{{ asset('assets/images/muktamart.png') }}" alt="Mukta Mart" class="brand-logo"
                        onerror="this.style.display='none'">

                    <div>
                        <div class="brand-name">Mukta Mart</div>
                        <div class="brand-tagline">
                            Your Trusted Shopping Partner
                        </div>
                    </div>

                </div>

                <div>
                    <h1 class="invoice-title">INVOICE</h1>
                    <div class="invoice-subtitle">
                        Original Customer Copy
                    </div>
                </div>

            </header>

            {{-- Invoice Meta --}}
            <section class="meta-section">

                <div class="meta-item">
                    <span class="meta-label">Invoice </span>
                    <span class="meta-value">{{ $invoice }}</span>
                </div>

                <div class="meta-item">
                    <span class="meta-label">Order Date</span>
                    <span class="meta-value">{{ $invoiceDate }}</span>
                </div>

                <div class="meta-item">
                    <span class="meta-label">Order Status</span>
                    <span>
                        <span class="status-badge {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </span>
                </div>

                <div class="meta-item">
                    <span class="meta-label">Payment Status</span>
                    <span class="meta-value">
                        {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                    </span>
                </div>

            </section>

            {{-- Customer and Store Information --}}
            <section class="address-section">

                <div>
                    <h3 class="section-heading">Bill / Ship To</h3>

                    <div class="address-content">

                        <strong>{{ $customerName }}</strong><br>

                        Phone: {{ $customerPhone }}<br>

                        Address: {{ $customerAddress }}

                        @if ($order->customer?->email)
                            <br>Email: {{ $order->customer->email }}
                        @endif

                    </div>
                </div>

                <div class="store-details">

                    <h3 class="section-heading">Invoice From</h3>

                    <div class="address-content">

                        <strong>Mukta Mart</strong><br>

                        Kalabagan, Dhaka, Bangladesh<br>

                        Email: muktamart@gmail.com<br>

                        Website: {{ parse_url(config('app.url'), PHP_URL_HOST) }}

                    </div>

                </div>

            </section>

            {{-- Product Details --}}
            <section class="table-wrapper">

                <table class="invoice-table">

                    <thead>
                        <tr>
                            <th style="width: 7%;">SL</th>
                            <th style="width: 33%;">Product</th>
                            <th style="width: 23%;">Description</th>
                            <th class="text-right" style="width: 13%;">Unit Price</th>
                            <th class="text-center" style="width: 10%;">Qty</th>
                            <th class="text-right" style="width: 14%;">Amount</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($items as $index => $item)
                            @php
                                $product = $item->product ?? null;

                                $variant = $item->variant ?? ($item->productVariant ?? null);

                                $productName = $product?->translation?->name ?? ($product?->name ?? 'Product');

                                $variantName = $variant?->variant_name ?? ($variant?->name ?? null);

                                $unitPrice = (float) ($item->price ?? 0);

                                $quantity = (int) ($item->quantity ?? 1);

                                $lineTotal = $unitPrice * $quantity;
                            @endphp

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="product-name">
                                        {{ $productName }}
                                    </div>

                                    @if ($variantName)
                                        <div class="product-description">
                                            Package: {{ $variantName }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="product-description">
                                        {{ $item->description ?? ($variantName ?? 'Product purchase') }}
                                    </div>
                                </td>

                                <td class="text-right">
                                    ৳{{ number_format($unitPrice, 2) }}
                                </td>

                                <td class="text-center">
                                    {{ $quantity }}
                                </td>

                                <td class="text-right">
                                    <strong>
                                        ৳{{ number_format($lineTotal, 2) }}
                                    </strong>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No order items found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </section>

            {{-- Totals --}}
            <section class="totals-section">

                <div class="totals-box">

                    <div class="total-row">
                        <span class="label">Subtotal</span>
                        <span class="value">
                            ৳{{ number_format($subtotal, 2) }}
                        </span>
                    </div>

                    @if ($discount > 0)
                        <div class="total-row">
                            <span class="label">Discount</span>
                            <span class="value" style="color:#15803d;">
                                - ৳{{ number_format($discount, 2) }}
                            </span>
                        </div>
                    @endif

                    <div class="total-row">
                        <span class="label">Delivery Charge</span>
                        <span class="value">
                            @if ($deliveryCharge > 0)
                                ৳{{ number_format($deliveryCharge, 2) }}
                            @else
                                <span style="color:#15803d;">FREE</span>
                            @endif
                        </span>
                    </div>

                    <div class="total-row grand-total">
                        <span class="label">Grand Total</span>
                        <span class="value">
                            ৳{{ number_format($grandTotal, 2) }}
                        </span>
                    </div>

                </div>

            </section>

            {{-- Payment Information --}}
            <section class="payment-box">

                <div>
                    <div class="payment-title">
                        ✓ Payment Method
                    </div>

                    <div class="payment-description">
                        Please pay the amount when you receive your products.
                    </div>
                </div>

                <div class="payment-method">
                    {{ $paymentMethod }}

                    <div style="font-size:10px;font-weight:500;margin-top:3px;">
                        Payment: {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                    </div>
                </div>

            </section>

            {{-- Customer Note --}}
            @if (!empty($order->note))
                <section class="note-box">

                    <div class="note-title">
                        Customer Note
                    </div>

                    <div class="note-content">
                        {{ $order->note }}
                    </div>

                </section>
            @endif

            {{-- Footer --}}
            <footer class="invoice-footer">

                <div class="thank-you">
                    Thank You For Shopping With Mukta Mart!
                </div>

                <div class="footer-text">
                    We appreciate your trust in us.
                    Your satisfaction is our priority.
                </div>

                <div class="footer-contact">
                    Mukta Mart | Kalabagan, Dhaka, Bangladesh<br>
                    Email: muktamart@gmail.com
                </div>

                <div class="footer-text" style="margin-top:18px;">
                    This is a computer-generated invoice.
                </div>

            </footer>

        </main>

    </div>

</body>

</html>

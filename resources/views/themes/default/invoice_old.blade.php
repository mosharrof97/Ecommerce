<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mukta Mart Invoice</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        koice: {
                            blue: '#1e40af',
                            dark: '#0f172a',
                            light: '#f8fafc',
                            gray: '#64748b',
                            accent: '#2563eb'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        /* Modern aesthetic custom styles */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }

        /* Printable Invoice exact shadow & border styling */
        .invoice-card {
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05), 0 4px 12px -2px rgba(0, 0, 0, 0.02);
        }



        /* Print Media Styles - Hides interactive elements cleanly */
        @media print {
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .invoice-card {
                box-shadow: none !important;
                border: none !important;
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            

            /* Prevent page break inside table rows */
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="min-h-screen py-6 md:py-12 px-3 sm:px-6">

    <!-- Top Action Bar (Non-printable) -->
    {{-- <div class="max-w-4xl mx-auto mb-6 flex flex-wrap justify-between items-center gap-4 no-print">
        <div class="flex items-center space-x-2">
            <span class="text-sm font-semibold text-slate-600"><i class="fa-solid fa-gear text-koice-accent mr-1"></i> Quick Controls:</span>
            <select id="currency-select" class="bg-white border border-slate-300 text-slate-700 text-sm rounded-lg p-2 focus:ring-koice-accent focus:border-koice-accent shadow-sm cursor-pointer">
                <option value="$">$ (USD)</option>
                <option value="€">€ (EUR)</option>
                <option value="£">£ (GBP)</option>
                <option value="৳">৳ (BDT)</option>
            </select>
        </div>
        <div class="flex items-center space-x-3">
            <button id="add-row-btn" class="inline-flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg shadow transition-all duration-200">
                <i class="fa-solid fa-plus mr-2"></i> Add Item
            </button>
            <button onclick="window.print()" class="inline-flex items-center px-5 py-2 bg-koice-accent hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                <i class="fa-solid fa-print mr-2"></i> Print / Save PDF
            </button>
        </div>
    </div> --}}

    <!-- Printable Invoice Container -->
    <main class="max-w-4xl mx-auto bg-white rounded-2xl p-6 sm:p-12 invoice-card border border-slate-100 relative text-slate-700">
        
        <!-- Header Section -->
        <header class="flex justify-between items-center pb-6">
            <!-- Brand Logo -->
            <div class="flex items-center space-x-1">
                <div class="text-3xl sm:text-4xl font-extrabold tracking-tight font-heading text-slate-800 flex items-center">Mukta Mart</div>
            </div>
            <!-- Document Title -->
            <h1 class="text-3xl sm:text-4xl font-bold font-heading text-slate-900 tracking-tight">Invoice</h1>
        </header>

        <!-- Divider Line -->
        <div class="border-b border-slate-200 mb-6"></div>

        <!-- Metadata Section (Date & Invoice Number) -->
        <section class="flex justify-between items-center text-sm font-medium text-slate-600 mb-8 pb-4 border-b border-slate-200">
            <div>
                <span class="font-bold text-slate-800">Date:</span> 
                <span class="font-medium text-slate-700 w-50 inline-block">{{ $order->order_date }}</span>
            </div>
            <div>
                <span class="font-bold text-slate-800">Invoice No:</span> 
                <span class="font-medium text-slate-700 w-24 text-right inline-block"> 16420 </span>
            </div>
        </section>

        <!-- Address Billing Details -->
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-10">
            <!-- Invoiced To -->
            <div>
                <h3 class="font-bold text-slate-900 mb-2 text-base">Invoiced To:</h3>
                <div class="text-slate-600 text-sm leading-relaxed font-normal space-y-0.5" contenteditable="true" spellcheck="false">
                    <p class="font-semibold text-slate-800">{{ $order->shipping_name }}</p>
                    <p>{{ $order->shipping_phone }}</p>
                    <p>{{ $order->shipping_address }}</p>
                </div>
            </div>

            <!-- Pay To -->
            <div class="sm:text-right">
                <h3 class="font-bold text-slate-900 mb-2 text-base">Pay To:</h3>
                <div class="text-slate-600 text-sm leading-relaxed font-normal space-y-0.5" contenteditable="true" spellcheck="false">
                    <p class="font-semibold text-slate-800">Mukta Mart</p>
                    <p>Kalabagan, Dhaka</p>
                    <p class="text-koice-accent">muktamart@gmail.com</p>
                </div>
            </div>
        </section>

        <!-- Items Table -->
        <section class="overflow-x-auto mb-6">
            <table class="w-full text-left border-collapse" id="invoice-table">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-800 text-sm font-bold bg-slate-50/50">
                        <th class="py-3 px-3 w-3/12">Service</th>
                        <th class="py-3 px-3 w-4/12">Description</th>
                        <th class="py-3 px-3 text-right w-2/12">Rate</th>
                        <th class="py-3 px-3 text-center w-1/12">QTY</th>
                        <th class="py-3 px-3 text-right w-2/12">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm" id="invoice-items">
                    <!-- Default Item 1 -->
                    @foreach ( $order->details as $item)                        
                    
                    <tr class="item-row hover:bg-slate-50/50 transition-colors">
                        <td class="py-3 px-2">
                            <span class="w-full font-medium text-slate-800"></span>
                        </td>
                        <td class="py-3 px-2">
                            <span class="w-full text-slate-600"> </span>
                        </td>
                        <td class="py-3 px-2 text-right">
                            <div class="flex items-center justify-end">
                                <span class="currency-symbol mr-0.5 text-slate-500">৳</span>
                                <span class="w-20 text-right item-rate font-medium text-slate-700"></span>
                            </div>
                        </td>
                        <td class="py-3 px-2 text-center">
                            <span class="w-12 text-center item-qty font-medium text-slate-700"> </span>
                        </td>
                        <td class="py-3 px-2 text-right font-semibold text-slate-800">
                            <span class="currency-symbol">৳</span><span class="item-amount">500.00</span>
                        </td>
                        
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </section>

        <!-- Summary & Totals Calculation Section -->
        <section class="flex flex-col sm:flex-row justify-end border-t border-slate-200 pt-4">
            <div class="w-full sm:w-72 space-y-3 text-sm">
                <!-- Sub Total -->
                <div class="flex justify-between items-center py-1">
                    <span class="font-bold text-slate-800">Sub Total:</span>
                    <span class="font-bold text-slate-800 text-base">
                        <span class="currency-symbol">$</span><span id="sub-total">2150.00</span>
                    </span>
                </div>

                <!-- Tax Calculation -->
                <div class="flex justify-between items-center py-1 border-t border-slate-100">
                    <div class="flex items-center space-x-1">
                        <span class="font-bold text-slate-800">Tax:</span>
                        <div class="inline-flex items-center text-xs text-slate-500">
                            (<span id="tax-rate" value="10" min="0" max="100" class="w-10 text-center p-0 font-medium">%</span>)
                        </div>
                    </div>
                    <span class="font-semibold text-slate-700">
                        <span class="currency-symbol">৳</span><span id="tax-amount">215.00</span>
                    </span>
                </div>

                <!-- Grand Total -->
                <div class="flex justify-between items-center py-2 border-t-2 border-slate-200 mt-2">
                    <span class="font-extrabold text-slate-900 text-lg">Total:</span>
                    <span class="font-extrabold text-slate-900 text-xl">
                        <span class="currency-symbol">৳</span><span id="grand-total">2365.00</span>
                    </span>
                </div>
            </div>
        </section>

        <!-- Invoice Note / Terms Footer -->
        <footer class="mt-16 pt-6 border-t border-slate-100 text-center text-xs text-slate-400">
            <p>Thank you for your business!</p>
        </footer>
    </main>

    <!-- jQuery Dynamic Calculations & Event Handler Scripts -->
    <script>
        $(document.body).ready(function() {
            
            // Function to format standard numerical currency
            function formatCurrency(amount) {
                return parseFloat(amount).toFixed(2);
            }

            // Function to recalculate all row amounts and totals
            function calculateInvoice() {
                let subTotal = 0;

                // Loop through each table row to calculate Amount = Rate * QTY
                $('#invoice-items .item-row').each(function() {
                    let rate = parseFloat($(this).find('.item-rate').val()) || 0;
                    let qty = parseFloat($(this).find('.item-qty').val()) || 0;
                    let amount = rate * qty;
                    
                    $(this).find('.item-amount').text(formatCurrency(amount));
                    subTotal += amount;
                });

                // Update Subtotal
                $('#sub-total').text(formatCurrency(subTotal));

                // Calculate Tax
                let taxPercentage = parseFloat($('#tax-rate').val()) || 0;
                let taxAmount = (subTotal * taxPercentage) / 100;
                $('#tax-amount').text(formatCurrency(taxAmount));

                // Calculate Grand Total
                let grandTotal = subTotal + taxAmount;
                $('#grand-total').text(formatCurrency(grandTotal));
            }

            
           

            // Initial calculation run
            calculateInvoice();
        });
    </script>
</body>
</html>
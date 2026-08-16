<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $saleInvoice->invoice_no }} - Printable Invoice</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: white; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 min-h-screen flex flex-col items-center">

    <!-- Action Bar -->
    <div class="max-w-4xl w-full flex justify-between items-center mb-4 no-print">
        <a href="{{ route('sales.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white px-3 py-2 rounded-lg border border-slate-200 shadow-sm">
            ← Back to Sale Invoices
        </a>
        <button onclick="window.print()" class="text-xs font-semibold text-white bg-slate-900 hover:bg-black px-4 py-2 rounded-lg shadow-sm">
            🖨️ Print / Save as PDF
        </button>
    </div>

    <!-- Printable Invoice Page -->
    <div class="max-w-4xl w-full bg-white p-8 rounded-xl shadow-lg border border-slate-200 space-y-6">
        
        <!-- Header -->
        <div class="flex justify-between items-start border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-wide">SCAFFOLDING & RENTAL SERVICES</h1>
                <p class="text-xs text-slate-600">Plot 45, Industrial Area, Sector 63, Noida, UP - 201301</p>
                <p class="text-xs text-slate-600">GSTIN: 09APLPK5918B1ZU | Phone: +91 98112 34567</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-slate-100 font-bold text-xs rounded border border-slate-200 uppercase">
                    {{ $saleInvoice->status === 'Performa' ? 'PERFORMA INVOICE' : 'TAX INVOICE' }}
                </span>
                <p class="text-lg font-bold text-slate-900 mt-2">{{ $saleInvoice->invoice_no }}</p>
                <p class="text-xs text-slate-500">Date: {{ $saleInvoice->date->format('d-M-Y') }}</p>
                <p class="text-xs text-slate-500">Gate Pass: {{ $saleInvoice->gate_pass_no }}</p>
            </div>
        </div>

        <!-- Addresses -->
        <div class="grid grid-cols-2 gap-6 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div>
                <p class="font-bold text-slate-900 uppercase tracking-wider text-[10px]">Billed To (Client)</p>
                <p class="font-bold text-sm text-slate-900 mt-1">{{ $saleInvoice->buyer_name }}</p>
                <p class="text-slate-600">{{ $saleInvoice->buyer_address ?? 'N/A' }}</p>
                <p class="text-slate-600 font-semibold mt-1">GSTIN: {{ $saleInvoice->buyer_gst ?? 'Unregistered' }}</p>
            </div>
            <div>
                <p class="font-bold text-slate-900 uppercase tracking-wider text-[10px]">Transport & Dispatch Info</p>
                <p class="text-slate-700 mt-1"><span class="font-semibold">Vehicle No:</span> {{ $saleInvoice->vehicle_number ?? 'N/A' }}</p>
                <p class="text-slate-700"><span class="font-semibold">Driver Name:</span> {{ $saleInvoice->driver_name ?? 'N/A' }}</p>
                <p class="text-slate-700"><span class="font-semibold">Transporter:</span> {{ $saleInvoice->transporter_name ?? 'N/A' }}</p>
                <p class="text-slate-700"><span class="font-semibold">E-Way Bill:</span> {{ $saleInvoice->eway_bill_no ?? 'N/A' }}</p>
            </div>
        </div>

        <!-- Line Items Table -->
        <table class="w-full text-left text-xs border border-slate-200">
            <thead class="bg-slate-100 border-b border-slate-200 font-bold text-slate-700">
                <tr>
                    <th class="p-2.5">Sr.</th>
                    <th class="p-2.5">Description of Goods / Services</th>
                    <th class="p-2.5 text-center">HSN/SAC</th>
                    <th class="p-2.5 text-center">Qty</th>
                    <th class="p-2.5 text-right">Rate (₹)</th>
                    <th class="p-2.5 text-right">Amount (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 font-medium">
                @foreach($saleInvoice->items as $index => $item)
                <tr>
                    <td class="p-2.5 text-slate-500">{{ $index + 1 }}</td>
                    <td class="p-2.5 font-bold text-slate-900">{{ $item->item_name }}</td>
                    <td class="p-2.5 text-center text-slate-500 font-mono">{{ $item->hsn_code ?? '7308' }}</td>
                    <td class="p-2.5 text-center">{{ $item->qty }} {{ $item->unit }}</td>
                    <td class="p-2.5 text-right">₹{{ number_format($item->rate, 2) }}</td>
                    <td class="p-2.5 text-right font-bold">₹{{ number_format($item->amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Summary -->
        <div class="flex justify-end text-xs">
            <div class="w-72 space-y-2 border border-slate-200 p-4 rounded-xl bg-slate-50">
                <div class="flex justify-between text-slate-600">
                    <span>Taxable Amount</span>
                    <span class="font-semibold text-slate-900">₹{{ number_format($saleInvoice->taxable_value, 2) }}</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>GST ({{ $saleInvoice->gst_type }})</span>
                    <span class="font-semibold text-slate-900">₹{{ number_format($saleInvoice->gst_amount, 2) }}</span>
                </div>
                @if($saleInvoice->discount_amount > 0)
                <div class="flex justify-between text-rose-600">
                    <span>Discount</span>
                    <span class="font-semibold">-₹{{ number_format($saleInvoice->discount_amount, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between pt-2 border-t border-slate-300 font-bold text-sm text-slate-900">
                    <span>Grand Total</span>
                    <span>₹{{ number_format($saleInvoice->grand_total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer Sign -->
        <div class="pt-12 flex justify-between items-end text-xs border-t border-slate-200">
            <div>
                <p class="text-slate-500">Terms: Computer generated invoice. No signature required.</p>
            </div>
            <div class="text-center">
                <div class="h-12"></div>
                <p class="font-bold text-slate-900 border-t border-slate-400 pt-1 px-6">Authorized Signatory</p>
            </div>
        </div>

    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - Invoice #{{ $sale->id }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .receipt {
            max-width: 300px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .company-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .branch-info {
            font-size: 10px;
            margin-bottom: 5px;
        }
        .invoice-info {
            margin-bottom: 10px;
            font-size: 11px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .items-table th,
        .items-table td {
            text-align: left;
            padding: 2px 0;
            font-size: 11px;
        }
        .items-table th {
            border-bottom: 1px solid #000;
            font-weight: bold;
        }
        .item-name {
            font-weight: bold;
        }
        .item-details {
            font-size: 10px;
            color: #666;
        }
        .totals {
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
        }
        .total-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .grand-total {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 15px;
            font-size: 10px;
        }
        @media print {
            body {
                padding: 0;
            }
            .receipt {
                border: none;
                max-width: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <div class="company-name">CAFÉ POS SYSTEM</div>
            <div class="branch-info">Your Friendly Neighborhood Café</div>
            <div class="branch-info">123 Main Street, City</div>
            <div class="branch-info">Tel: (555) 123-4567</div>
        </div>

        <!-- Invoice Information -->
        <div class="invoice-info">
            <div><strong>Invoice:</strong> #{{ $sale->id }}</div>
            <div><strong>Date:</strong> {{ $sale->created_at->format('M d, Y H:i:s') }}</div>
            <div><strong>Cashier:</strong> Admin</div>
            @if($sale->customer_id)
            <div><strong>Customer:</strong> {{ $sale->customer->name ?? 'Walk-in' }}</div>
            @endif
        </div>

        <!-- Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align: right;">Qty</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td colspan="4">
                        <div class="item-name">{{ $item->product->name }}</div>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: right;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">${{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align: right;">${{ number_format($item->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <div class="total-line">
                <span>Subtotal:</span>
                <span>${{ number_format($sale->subtotal, 2) }}</span>
            </div>
            
            @if($sale->discount_amount > 0)
            <div class="total-line">
                <span>Discount:</span>
                <span>-${{ number_format($sale->discount_amount, 2) }}</span>
            </div>
            @endif
            
            @if($sale->tax_amount > 0)
            <div class="total-line">
                <span>Tax:</span>
                <span>${{ number_format($sale->tax_amount, 2) }}</span>
            </div>
            @endif
            
            <div class="total-line grand-total">
                <span>TOTAL:</span>
                <span>${{ number_format($sale->total_amount, 2) }}</span>
            </div>
            
            <div class="total-line" style="margin-top: 10px;">
                <span>Payment Method:</span>
                <span>{{ strtoupper(str_replace('_', ' ', $sale->payment_method)) }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div>Thank you for your business!</div>
            <div>Please come again!</div>
            <div style="margin-top: 10px;">{{ now()->format('Y-m-d H:i:s') }}</div>
        </div>
    </div>

    <script>
        // Auto-print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>

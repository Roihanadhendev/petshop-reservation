<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Receipt - {{ $transaction->invoice_number }}</title>
    <style>
        @media print {
            @page { margin: 0; size: 80mm auto; }
            body { margin: 0; }
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
            color: #000;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }
        .items td { padding: 2px 0; }
        .store-name { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        .no-print { text-align: center; margin: 20px 0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding: 10px 30px; cursor: pointer; font-size: 14px; background: #4f46e5; color: white; border: none; border-radius: 6px;">
            🖨️ Print Receipt
        </button>
    </div>

    <div class="center">
        <p class="store-name">🐾 PETSHOP POS</p>
        <p>Jl. Contoh No. 123</p>
        <p>Telp: 021-1234567</p>
    </div>

    <div class="divider"></div>

    <div class="row">
        <span>Invoice:</span>
        <span class="bold">{{ $transaction->invoice_number }}</span>
    </div>
    <div class="row">
        <span>Date:</span>
        <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
    </div>
    <div class="row">
        <span>Cashier:</span>
        <span>{{ $transaction->user->name ?? '-' }}</span>
    </div>
    @if($transaction->customer)
    <div class="row">
        <span>Customer:</span>
        <span>{{ $transaction->customer->name }}@if($transaction->customer->is_member) ⭐@endif</span>
    </div>
    @endif

    <div class="divider"></div>

    <table class="items">
        @foreach($transaction->details as $detail)
            <tr>
                <td colspan="2">{{ $detail->product->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>&nbsp;&nbsp;{{ $detail->qty }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <div class="row">
        <span>Subtotal:</span>
        <span>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
    </div>
    @if($transaction->discount_amount > 0)
    <div class="row">
        <span>Discount (Member 5%):</span>
        <span>- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
    </div>
    @endif
    <div class="row bold" style="font-size: 14px; margin-top: 4px;">
        <span>TOTAL:</span>
        <span>Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</span>
    </div>

    <div class="divider"></div>

    <div class="row">
        <span>Payment:</span>
        <span>{{ ucfirst($transaction->payment_method) }}</span>
    </div>

    <div class="divider"></div>

    <div class="center" style="margin-top: 8px;">
        <p>Thank you for your purchase!</p>
        <p style="font-size: 10px; margin-top: 4px;">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
    </div>

    <script>
        window.onload = function() { window.print(); };
    </script>
</body>
</html>

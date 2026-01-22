@php
$paid = $transaction->status === 'paid';
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Digital Ticket - Tirta Sayaga</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f7fafd; color: #222; }
        .ticket-box { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px #0001; max-width: 600px; margin: 32px auto; padding: 32px; }
        h2 { color: #1e90ff; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 8px 12px; border-bottom: 1px solid #eee; }
        th { background: #eaf6ff; color: #1e90ff; }
        .total { font-weight: bold; color: #1e90ff; font-size: 1.2em; }
        .status { padding: 8px 16px; border-radius: 8px; display: inline-block; margin-bottom: 16px; }
        .status.pending { background: #fffbe6; color: #bfa100; }
        .status.paid { background: #e6fff2; color: #00bfae; }
        .qris { margin: 24px 0; text-align: center; }
        .qris img { width: 180px; border-radius: 8px; }
        .confirm-btn {
            display: inline-block;
            background: linear-gradient(90deg, #1e90ff, #00bfae);
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 16px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="ticket-box">
    <h2>Digital Ticket - Tirta Sayaga</h2>
    <div class="status {{ $paid ? 'paid' : 'pending' }}">
        Status: {{ $paid ? 'LUNAS' : 'MENUNGGU PEMBAYARAN' }}
    </div>
    <p><b>Booking #{{ $transaction->id }}</b></p>
    <p>Nama: <b>{{ $transaction->name }}</b><br>Email: {{ $transaction->email }}</p>
    <table>
        <tr>
            <th>Fasilitas</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        @foreach($transaction->details as $detail)
        <tr>
            <td>{{ $detail->destination->title }}</td>
            <td>{{ $detail->qty }}</td>
            <td>Rp {{ number_format($detail->price) }}</td>
            <td>Rp {{ number_format($detail->subtotal) }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="3" class="total">Total</td>
            <td class="total">Rp {{ number_format($transaction->total_price) }}</td>
        </tr>
    </table>
    @if(!$paid)
    <div class="qris">
        <p>Silakan lakukan pembayaran QRIS ke kasir atau scan QR berikut:</p>
        <img src="https://qris.id/api-doc/assets/img/MPM_QRIS_Dasar.jpg" alt="QRIS Payment">
        <p>Setelah melakukan pembayaran, klik tombol di bawah ini untuk mengkonfirmasi:</p>
        <a href="{{ url('/booking/' . $transaction->id . '/confirm') }}" class="confirm-btn">
            Konfirmasi Pembayaran
        </a>
    </div>
    @else
    <p style="color:#00bfae;font-weight:bold;">Pembayaran Anda telah berhasil! Tiket ini berlaku sebagai digital ticket masuk.</p>
    @endif
    <p style="font-size:0.9em;color:#888;margin-top:32px;">Tunjukkan email ini di loket masuk Tirta Sayaga Ciseeng.</p>
</div>
</body>
</html>

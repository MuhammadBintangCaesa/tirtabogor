<?php

namespace App\Http\Controllers;

use App\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nik' => 'required|numeric|digits:16',
            'email' => 'required|email',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $transaction = Transaction::create([
            'name' => $request->name,
            'nik' => $request->nik,
            'email' => $request->email,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => 150000, // Harga contoh, bisa disesuaikan
            'status' => 'pending',
            'payment_method' => 'qris'
        ]);

        // Kirim email
        Mail::send('emails.booking', ['transaction' => $transaction], function($message) use ($transaction) {
            $message->to($transaction->email)
                    ->subject('Konfirmasi Pemesanan - Pemandian Air Panas Tirta Sayaga');
        });

        return response()->json([
            'success' => true,
            'message' => 'Pemesanan berhasil! Silakan cek email Anda untuk instruksi pembayaran.'
        ]);
    }
}
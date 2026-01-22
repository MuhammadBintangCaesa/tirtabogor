<?php
namespace App\Http\Controllers;
use App\Models\Transaction;
use App\Models\BookingDetail;
use App\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nik' => 'required|string|size:16',
            'phone' => 'required|string|max:20',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'facilities' => 'array',
            'total_price' => 'required|numeric|min:0'
        ]);

        // Create transaction
        $transaction = Transaction::create([
            'name' => $request->name,
            'email' => $request->email,
            'nik' => $request->nik,
            'phone' => $request->phone,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => $request->total_price,
            'status' => 'pending',
            'booking_code' => 'TS-' . strtoupper(Str::random(8))
        ]);

        // Create booking details
        if ($request->has('facilities')) {
            foreach ($request->facilities as $facilityId) {
                $facility = Destination::find($facilityId);
                if ($facility) {
                    BookingDetail::create([
                        'transaction_id' => $transaction->id,
                        'destination_id' => $facilityId,
                        'qty' => 1,
                        'price' => $facility->price,
                        'subtotal' => $facility->price
                    ]);
                }
            }
        }

        // Send email
        Mail::send('emails.booking', ['transaction' => $transaction], function($message) use ($transaction) {
            $message->to($transaction->email)
                    ->subject('Booking Confirmation - ' . $transaction->booking_code);
        });

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil! Silakan cek email Anda untuk instruksi pembayaran.',
            'booking_code' => $transaction->booking_code
        ]);
    }

    public function confirmPayment(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => 'paid']);

        // Send confirmation email
        \Mail::send('emails.booking', ['transaction' => $transaction], function($message) use ($transaction) {
            $message->to($transaction->email)
                    ->subject('Payment Confirmed - ' . $transaction->booking_code);
        });

        if ($request->isMethod('get')) {
            return view('booking.success', ['transaction' => $transaction]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi!'
        ]);
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Destination;

class BookingDetail extends Model
{
    protected $fillable = [
        'transaction_id', 'destination_id', 'qty', 'price', 'subtotal'
    ];

    public function transaction() {
        return $this->belongsTo(Transaction::class);
    }

    public function destination() {
        return $this->belongsTo(Destination::class);
    }
}

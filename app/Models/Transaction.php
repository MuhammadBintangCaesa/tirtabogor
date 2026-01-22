<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'name', 'nik', 'email', 'start_date', 'end_date', 'total_price', 'status', 'payment_method', 'user_id'
    ];

    public function details() {
        return $this->hasMany(BookingDetail::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}

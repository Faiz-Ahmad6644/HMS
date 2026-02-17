<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'room_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'check_in',
        'check_out',
        'total_price',
        'status',
    ];

    /**
     * Get the room associated with the booking.
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

/**
 * Relationship: A booking can have many transactions (ledger entry, payments, etc.)
 */
public function transactions()
{
    return $this->hasMany(Transaction::class);
}

/**
 * Logic: Sum all actual cash payments (ignores the 'pending' ledger entry)
 */
public function getTotalPaid()
{
    return $this->transactions()
                ->where('payment_method', '!=', 'pending')
                ->sum('amount');
}

/**
 * Logic: Calculate how much the guest still owes
 */
public function getRemainingBalance()
{
    return $this->total_price - $this->getTotalPaid();
}

}

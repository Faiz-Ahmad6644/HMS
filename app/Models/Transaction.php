<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\Booking;

class Transaction extends Model
{
    use HasFactory;

    // These are the fields we allowed in your migration
    protected $fillable = [
        'hotel_id', 
        'booking_id', 
        'customer_id', 
        'amount', 
        'type', 
        'payment_method', 
        'reference_number', 
        'description', 
        'processed_by',
    ];

    /**
     * Relationship: Every transaction belongs to a hotel.
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Relationship: A transaction might belong to a specific booking.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Relationship: To see which staff member recorded this payment.
     */
    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
    /**
 * Relationship: Each transaction belongs to a customer
 */
public function customer()
{
    return $this->belongsTo(Customer::class);
}




}
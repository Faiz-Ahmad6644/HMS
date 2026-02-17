<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'hotel_id',
        'is_active',
        
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relationships

    /**
     * Hotel this user belongs to
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    

    /**
     * Hotels managed by this user (if hotel admin)
     */
    public function managedHotel()
    {
        return $this->hasOne(Hotel::class, 'admin_id');
    }

    /**
     * Hotels created by this user (if super admin)
     */
    public function createdHotels()
    {
        return $this->hasMany(Hotel::class, 'created_by');
    }

    // Helper Methods

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    /**
     * Check if user is hotel admin
     */
    public function isHotelAdmin(): bool
    {
        return $this->hasRole('hotel-admin');
    }

    /**
     * Get user's hotel ID
     */
    public function getHotelId()
    {
        return $this->hotel_id;
    }

    /**
     * Check if user has access to a specific hotel
     */
    public function hasAccessToHotel($hotelId): bool
    {
        // Super admin has access to all hotels
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Hotel admin only has access to their hotel
        return $this->hotel_id == $hotelId;
    }

    // Scopes

    /**
     * Scope to get active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get users by hotel
     */
    public function scopeByHotel($query, $hotelId)
    {
        return $query->where('hotel_id', $hotelId);
    }

    /**
     * Scope to get super admins
     */
    public function scopeSuperAdmins($query)
    {
        return $query->role('super-admin');
    }

    /**
     * Scope to get hotel admins
     */
    public function scopeHotelAdmins($query)
    {
        return $query->role('hotel-admin');
    }
   
}
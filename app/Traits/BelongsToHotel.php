<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToHotel
{
    /**
     * Boot the trait
     */
    protected static function bootBelongsToHotel()
    {
        // Automatically add hotel_id when creating
        static::creating(function ($model) {
            if (auth()->check() && !$model->hotel_id) {
                $user = auth()->user();
                
                // If hotel admin, use their hotel_id
                if ($user->isHotelAdmin() && $user->hotel_id) {
                    $model->hotel_id = $user->hotel_id;
                }
            }
        });

        // Automatically scope queries for hotel admins
        static::addGlobalScope('hotel', function (Builder $builder) {
            if (auth()->check()) {
                $user = auth()->user();
                
                // If hotel admin, only show their hotel's data
                if ($user->isHotelAdmin() && $user->hotel_id) {
                    $builder->where($builder->getModel()->getTable() . '.hotel_id', $user->hotel_id);
                }
                // Super admin sees all
            }
        });
    }

    /**
     * Relationship to hotel
     */
    public function hotel()
    {
        return $this->belongsTo(\App\Models\Hotel::class);
    }

    /**
     * Scope to filter by hotel
     */
    public function scopeForHotel($query, $hotelId)
    {
        return $query->where('hotel_id', $hotelId);
    }
}
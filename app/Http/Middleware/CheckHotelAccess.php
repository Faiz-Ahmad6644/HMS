<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckHotelAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Super admin can access everything
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Hotel admin must have a hotel assigned
        if ($user->isHotelAdmin() && !$user->hotel_id) {
            abort(403, 'No hotel assigned to your account. Please contact administrator.');
        }

        // Check if route has hotel parameter
        $hotelId = $request->route('hotel') ?? $request->route('hotel_id');

        if ($hotelId) {
            // Check if user has access to this hotel
            if (!$user->hasAccessToHotel($hotelId)) {
                abort(403, 'You do not have access to this hotel.');
            }
        }
        if($hoteld){
            if(!$user->hasAccessToHotel($hotelId)){
                abort(403, 'You do not have access to this hotel');
            }
        }

        return $next($request);
    }
}
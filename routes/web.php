<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\RoomController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| Guest Routes (Not Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Root redirect to login
    Route::get('/', function () {
        return redirect()->route('login');
    });
    
    // Login Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Register Routes
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // Dashboard - Main page after login
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    /*
    |--------------------------------------------------------------------------
    | Super Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:super-admin'])->group(function () {
        // Hotel Management Routes will be added in Module 1
        // Route::resource('hotels', HotelController::class);
        
        // User Management Routes
        // Route::resource('users', UserController::class);
    });
    
    /*
    |--------------------------------------------------------------------------
    | Hotel Admin & Super Admin Routes (with hotel access check)
    |--------------------------------------------------------------------------
    */
    Route::middleware('hotel.access')->group(function () {
        // Room Management Routes will be added in Module 2
        // Route::resource('rooms', RoomController::class);
        
        // Booking Management Routes will be added in Module 3
        // Route::resource('bookings', BookingController::class);
        
        // Customer/CRM Routes will be added in Module 4
        // Route::resource('customers', CustomerController::class);
        
        // Voucher Management Routes will be added in Module 5
        // Route::resource('vouchers', VoucherController::class);
        
        // Accounts & Financial Routes will be added in Module 6
        // Route::prefix('accounts')->group(function () {
        //     Route::get('/ledger', [AccountController::class, 'ledger'])->name('accounts.ledger');
        //     Route::get('/payments', [AccountController::class, 'payments'])->name('accounts.payments');
        //     Route::get('/reports', [AccountController::class, 'reports'])->name('accounts.reports');
        // });
    });
    // This route is for showing the form

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.updateStatus');

// This route is for saving the data (the "Submit" button)
Route::post('/rooms/store', [RoomController::class, 'store'])->name('rooms.store');

Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

// To show the edit form
Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');

// To handle the actual saving of data
Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
});
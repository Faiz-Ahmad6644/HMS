<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AccountController;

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
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');
    
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. Route to start impersonating (Takes the User ID as a parameter)
Route::get('/impersonate/{user}', [HotelController::class, 'impersonate'])->name('admin.impersonate');

// 2. Route to stop impersonating and go back
Route::get('/stop-impersonate', [HotelController::class, 'stopImpersonate'])->name('admin.stopImpersonate');

// Inside your existing Route::middleware(['auth'])->group(function () { ...
Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    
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

    // --- WORKING ROUTES (Moved out of hotel.access for now) ---

    // --- ROOMS ---
    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.updateStatus');
    Route::post('/rooms/store', [RoomController::class, 'store'])->name('rooms.store');
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
    Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
    Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
 

    // --- BOOKINGS ---
    
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/confirm', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/finalize', [BookingController::class, 'finalize'])->name('bookings.finalize');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    
    Route::post('/bookings/{id}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');

    Route::get('/bookings/{booking}/invoice', [BookingController::class, 'generateInvoice'])->name('bookings.invoice');
    
    
// Grouping these under an 'admin' prefix or just placing them is fine for now
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/create', [HotelController::class, 'create'])->name('hotels.create');
Route::post('/hotels', [HotelController::class, 'store'])->name('hotels.store');

// Edit form
Route::get('/hotels/{hotel}/edit', [HotelController::class, 'edit'])->name('hotels.edit');
// Update logic
Route::put('/hotels/{hotel}', [HotelController::class, 'update'])->name('hotels.update');
// Delete logic
Route::delete('/hotels/{hotel}', [HotelController::class, 'destroy'])->name('hotels.destroy');

// SuperAdmin - Manage Hotel Managers
Route::get('/admins', [App\Http\Controllers\HotelController::class, 'listAdmins'])->name('admins.index');

// Toggle Admin Active/Inactive Status
Route::patch('/admins/{user}/toggle', [HotelController::class, 'toggleAdminStatus'])->name('admins.toggle');


// Reset Admin Password
Route::put('/admins/{user}/reset-password', [HotelController::class, 'resetAdminPassword'])->name('admins.reset-password');

// SuperAdmin - Manage All System Users
Route::get('/users', [App\Http\Controllers\HotelController::class, 'listAllUsers'])->name('users.index');

// Route to show the list of users (You already have this working)
Route::get('/users', [HotelController::class, 'listAllUsers'])->name('users.index');

// NEW: Routes to add a standalone user
Route::get('/users/create', [HotelController::class, 'createUser'])->name('users.create');
Route::post('/users/store', [HotelController::class, 'storeUser'])->name('users.store');

Route::get('/users/create', [App\Http\Controllers\HotelController::class, 'createUser'])->name('users.create');
Route::post('/users/store', [App\Http\Controllers\HotelController::class, 'storeUser'])->name('users.store');



// Customer Management Routes
Route::resource('customers', CustomerController::class);




// 1. Add this specific POST route for the confirmation logic
Route::post('bookings/confirm', [BookingController::class, 'confirmStore'])->name('bookings.confirmStore');

// 2. Your existing resource route
Route::resource('bookings', BookingController::class);

// Update/Delete routes for Users inside HotelController
Route::get('/users/{user}/edit', [HotelController::class, 'editUser'])->name('users.edit');
Route::put('/users/{user}', [HotelController::class, 'updateUser'])->name('users.update');
Route::delete('/users/{user}', [HotelController::class, 'destroyUser'])->name('users.destroy');

Route::post('/bookings/{id}/payment', [BookingController::class, 'recordPayment'])->name('bookings.record-payment');

Route::post('/bookings/{id}/payment', [App\Http\Controllers\BookingController::class, 'recordPayment'])->name('bookings.record-payment');

// Reports Route
Route::get('/accounts/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');

Route::get('/accounts/reports/download', [App\Http\Controllers\ReportController::class, 'downloadPDF'])->name('reports.download');

// Ledger and Payments Routes
Route::get('/accounts/ledger', [App\Http\Controllers\ReportController::class, 'ledger'])->name('accounts.ledger');
Route::get('/accounts/payments', [App\Http\Controllers\ReportController::class, 'payments'])->name('accounts.payments');





});
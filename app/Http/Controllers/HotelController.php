<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HotelController extends Controller
{
    /**
     * Display a list of all hotels for the SuperAdmin.
     */
    public function index()
    {
        // We get all hotels from the database
        // 'with(admin)' helps us see who manages the hotel without extra database queries
        $hotels = Hotel::with('admin')->latest()->paginate(10);

        return view('hotels.index', compact('hotels'));
    }

    /**
     * Show the form to add a new hotel.
     */
    public function create()
    {
        return view('hotels.create');
    }

public function store(Request $request)
{
    // 1. Comprehensive Validation for all input fields
    $request->validate([
        'name'         => 'required|string|max:255',
        'city'         => 'required|string|max:255',
        'state'        => 'nullable|string|max:255',
        'country'      => 'nullable|string|max:255',
        'address'      => 'nullable|string',
        'phone'        => 'nullable|string|max:20',
        'email'        => 'nullable|email',
        'website'      => 'nullable|url',
        'description'  => 'nullable|string',
        'admin_name'   => 'required|string|max:255',
        'admin_email'  => 'required|email|unique:users,email',
        'password'     => 'required|min:8',
        'logo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',        
    ]);

    // Handle Logo Upload
    $logoPath = null;
    if ($request->hasFile('logo')) {
        $logoPath = $request->file('logo')->store('hotel_logos', 'public');
    }

    // 2. Create the Hotel with ALL columns
    $hotel = \App\Models\Hotel::create([
        'name'         => $request->name,
        'city'         => $request->city,
        'state'        => $request->state,
        'country'      => $request->country,
        'address'      => $request->address,
        'phone'        => $request->phone,
        'email'        => $request->email,
        'website'      => $request->website,
        'description'  => $request->description,
        'logo'         => $logoPath,
        'is_active'    => 1,
        'created_by'   => auth()->id(),
    ]);

    // 3. Create the Admin User
 // 3. Create the Admin User
    $user = \App\Models\User::create([
        'name'      => $request->admin_name,
        'email'     => $request->admin_email,
        'password'  => \Illuminate\Support\Facades\Hash::make($request->password),
        'hotel_id'  => $hotel->id,
        // 'role' => 'hotel-admin', 
        'is_active' => 1,
    ]);

    // 4. Assign the actual Spatie Role (This is the "real" way roles are saved)
    $user->assignRole('hotel-admin');

    // 5. Link the Admin back to the Hotel
    $hotel->update(['admin_id' => $user->id]);

    return redirect()->route('hotels.index')->with('success', 'Hotel and Admin created successfully!');
}

    /**
 * Show the form for editing the hotel.
 */
public function edit(Hotel $hotel)
{
    // We load the hotel and its admin to show in the form
    $hotel->load('admin');
    return view('hotels.edit', compact('hotel'));
}
/**
 * Update the hotel in the database.
 */
public function update(Request $request, Hotel $hotel)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'address' => 'nullable|string',
    ]);

    $hotel->update([
        'name' => $request->name,
        'city' => $request->city,
        'address' => $request->address,
        'is_active' => $request->has('is_active') ? 1 : 0,
    ]);

    return redirect()->route('hotels.index')->with('success', 'Hotel updated successfully!');
}

/**
 * Remove the hotel from the database.
 */
public function destroy(Hotel $hotel)
{
    // If you use SoftDeletes, it won't actually disappear from the DB
    $hotel->delete();
    return redirect()->route('hotels.index')->with('success', 'Hotel deleted successfully!');
}

/**
 * Display a list of all Hotel Managers.
 */
/**
 * Display a list of all Hotel Managers using the Role package.
 */
/**
 * Display a list of all Hotel Managers using the Role package.
 */
public function listAdmins()
{
    // Instead of where('role', ...), we use the scope provided by the Spatie package
    // This looks into the 'roles' table and finds users linked to 'hotel-admin'
    $admins = \App\Models\User::role('hotel-admin')
                ->with('hotel')
                ->latest()
                ->paginate(15);

    return view('admins.index', compact('admins'));
}

/**
 * Toggle Admin account status (Active/Inactive).
 */
public function toggleAdminStatus(\App\Models\User $user)
{
    $user->update(['is_active' => !$user->is_active]);
    
    $status = $user->is_active ? 'activated' : 'deactivated';
    return back()->with('success', "Manager account has been {$status}.");
}

/**
 * Reset Admin password to a default one.
 */
public function resetAdminPassword(Request $request, \App\Models\User $user)
{
    $request->validate([
        'new_password' => 'required|string|min:8',
    ]);

    $user->update([
        'password' => Hash::make($request->new_password)
    ]);

    return back()->with('success', "Password for {$user->name} has been updated manually.");
}

/**
 * Display a list of all system users.
 */
public function listAllUsers()
{
    // Fetch all users with their roles and linked hotels
    $users = \App\Models\User::with(['roles', 'hotel'])
                ->latest()
                ->paginate(20);

    return view('users.index', compact('users'));
}

/**
     * Show the form for creating a new system user (Hotel Admin).
     */
    public function createUser()
    {
        // Get all hotels so we can pick one in the dropdown
        $hotels = Hotel::orderBy('name', 'asc')->get();
        return view('users.create', compact('hotels'));
    }

    /**
     * Store a newly created user in the database.
     */
public function storeUser(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'hotel_id' => 'required|exists:hotels,id',
        'role'     => 'required' // New validation for role
    ]);

    $user = User::create([
        'name'      => $request->name,
        'email'     => $request->email,
        'password'  => Hash::make($request->password),
        'hotel_id'  => $request->hotel_id,
        'role'      => $request->role, // Save the selected role (manager or hotel-admin)
        'is_active' => 1,
    ]);

    // Assigning the Spatie Role dynamically
    $user->assignRole($request->role);

    return redirect()->route('users.index')->with('success', 'User added successfully!');
}

/**
 * Show the form for editing a system user.
 */
public function editUser(\App\Models\User $user)
{
    // Get all hotels so we can change the user's property if needed
    $hotels = Hotel::orderBy('name', 'asc')->get();
    
    // We get all roles to let SuperAdmin change the designation
    $roles = \Spatie\Permission\Models\Role::all();

    return view('users.edit', compact('user', 'hotels', 'roles'));
}


/**
 * Update the user details and role.
 */
public function updateUser(Request $request, \App\Models\User $user)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email,' . $user->id,
        'hotel_id' => 'required|exists:hotels,id',
        'role'     => 'required'
    ]);

    $user->update([
        'name'     => $request->name,
        'email'    => $request->email,
        'hotel_id' => $request->hotel_id,
        'role'     => $request->role, // Syncing your manual role column
    ]);
    

    // Use Spatie to update the official role
    $user->syncRoles([$request->role]);

    // Optional: Update password if provided
    if ($request->filled('password')) {
        $user->update(['password' => Hash::make($request->password)]);
    }

    return redirect()->route('users.index')->with('success', 'User updated successfully!');
}


/**
 * Delete a user from the system.
 */
public function destroyUser(\App\Models\User $user)
{
    // Security: Don't let the SuperAdmin delete themselves
    if (auth()->id() === $user->id) {
        return back()->with('error', 'Self-deletion is not permitted.');
    }

    $user->delete();
    return redirect()->route('users.index')->with('success', 'User account removed.');
}

/**
 * Start impersonating a user.
 */
public function impersonate(User $user)
{
    // 1. Security: Use your helper method to ensure only Super Admins can do this
    if (!auth()->user()->isSuperAdmin()) {
        abort(403, 'Unauthorized action.');
    }

    // 2. Prevent Super Admin from impersonating themselves
    if (auth()->id() === $user->id) {
        return back()->with('error', 'You cannot impersonate yourself.');
    }

    // 3. Store the current Super Admin ID in the session "secret pocket"
    session()->put('impersonator_id', auth()->id());

    // 4. Log in as the target user
    auth()->login($user);

    return redirect()->route('dashboard')->with('success', 'You are now impersonating ' . $user->name);
}

/**
 * Stop impersonating and return to the Super Admin account.
 */
public function stopImpersonate()
{
    // 1. Check if we actually have a Super Admin ID saved
    $adminId = session()->get('impersonator_id');

    if ($adminId) {
        // 2. Log back in as the original Super Admin
        auth()->loginUsingId($adminId);

        // 3. Clear the session pocket
        session()->forget('impersonator_id');

        return redirect()->route('users.index')->with('success', 'Welcome back, Super Admin!');
    }

    return redirect()->route('dashboard');
}


}
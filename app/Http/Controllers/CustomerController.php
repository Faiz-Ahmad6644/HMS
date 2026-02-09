<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;


class CustomerController extends Controller
{
public function index()
{
    // Get the hotel ID of the logged-in admin
    $hotelId = auth()->user()->hotel_id;

    // Fetch customers belonging to this hotel
    $customers = Customer::where('hotel_id', $hotelId)->latest()->get();

    return view('customers.index', compact('customers'));
}

    public function create()
    {
        return view('customers.create');
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:customers,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string',
    ]);

    // Create the customer and manually attach the logged-in admin's hotel_id
    Customer::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'phone'    => $request->phone,
        'address'  => $request->address,
        'hotel_id' => auth()->user()->hotel_id, // This ensures they show up in the list!
    ]);

    return redirect()->route('customers.index')
                     ->with('success', 'New customer registered successfully!');
}

    public function edit(Customer $customer)
{
    // Ensure the admin only edits customers belonging to their hotel
    if (auth()->user()->hotel_id !== $customer->hotel_id && !auth()->user()->isSuperAdmin()) {
        abort(403);
    }

    return view('customers.edit', compact('customer'));
}

public function update(Request $request, Customer $customer)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:customers,email,' . $customer->id,
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string',
    ]);

    $customer->update($request->all());

    return redirect()->route('customers.index')->with('success', 'Customer updated successfully!');
}

public function destroy(Customer $customer)
{
    // Security check
    if (auth()->user()->hotel_id !== $customer->hotel_id && !auth()->user()->isSuperAdmin()) {
        abort(403);
    }

    $customer->delete();

    return redirect()->route('customers.index')->with('success', 'Customer deleted successfully!');
}
}
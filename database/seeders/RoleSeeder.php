<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // Hotel Management
            'view-hotels',
            'create-hotels',
            'edit-hotels',
            'delete-hotels',
            
            // Room Management
            'view-rooms',
            'create-rooms',
            'edit-rooms',
            'delete-rooms',
            
            // Booking Management
            'view-bookings',
            'create-bookings',
            'edit-bookings',
            'delete-bookings',
            
            // Customer/CRM Management
            'view-customers',
            'create-customers',
            'edit-customers',
            'delete-customers',
            
            // Voucher Management
            'view-vouchers',
            'create-vouchers',
            'edit-vouchers',
            'delete-vouchers',
            
            // Accounts Management
            'view-accounts',
            'create-accounts',
            'edit-accounts',
            'delete-accounts',
            'view-reports',
            
            // User Management
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles and Assign Permissions

        // Super Admin Role - Has all permissions
        $superAdmin = Role::create(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Hotel Admin Role - Has limited permissions (only for their hotel)
        $hotelAdmin = Role::create(['name' => 'hotel-admin']);
        $hotelAdmin->givePermissionTo([
            'view-rooms',
            'create-rooms',
            'edit-rooms',
            'delete-rooms',
            'view-bookings',
            'create-bookings',
            'edit-bookings',
            'delete-bookings',
            'view-customers',
            'create-customers',
            'edit-customers',
            'delete-customers',
            'view-vouchers',
            'create-vouchers',
            'edit-vouchers',
            'delete-vouchers',
            'view-accounts',
            'create-accounts',
            'edit-accounts',
            'view-reports',
        ]);

        echo "Roles and Permissions created successfully!\n";
    }
}
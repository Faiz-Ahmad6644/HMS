<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Hotel;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create Super Admin User
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@hotel.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        $superAdmin->assignRole('super-admin');
        echo "✓ Super Admin created (superadmin@hotel.com)\n";

        // Create Sample Hotels with Hotel Admins
        
        // Hotel 1: Grand Plaza Hotel
        $hotel1 = Hotel::create([
            'name' => 'Grand Plaza Hotel',
            'slug' => 'grand-plaza-hotel',
            'address' => '123 Main Street',
            'city' => 'Karachi',
            'state' => 'Sindh',
            'country' => 'Pakistan',
            'postal_code' => '75500',
            'phone' => '+92-21-12345678',
            'email' => 'info@grandplaza.com',
            'website' => 'https://grandplaza.com',
            'description' => 'Luxury 5-star hotel in the heart of Karachi',
            'is_active' => true,
            'created_by' => $superAdmin->id,
        ]);

        $hotelAdmin1 = User::create([
            'name' => 'Ahmed Khan',
            'email' => 'ahmed@grandplaza.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'hotel_id' => $hotel1->id,
            'is_active' => true,
        ]);
        $hotelAdmin1->assignRole('hotel-admin');
        $hotel1->update(['admin_id' => $hotelAdmin1->id]);
        echo "✓ Grand Plaza Hotel created with admin (ahmed@grandplaza.com)\n";

        // Hotel 2: Ocean View Resort
        $hotel2 = Hotel::create([
            'name' => 'Ocean View Resort',
            'slug' => 'ocean-view-resort',
            'address' => '456 Beach Road',
            'city' => 'Karachi',
            'state' => 'Sindh',
            'country' => 'Pakistan',
            'postal_code' => '75600',
            'phone' => '+92-21-87654321',
            'email' => 'info@oceanview.com',
            'website' => 'https://oceanview.com',
            'description' => 'Beautiful beach resort with ocean views',
            'is_active' => true,
            'created_by' => $superAdmin->id,
        ]);

        $hotelAdmin2 = User::create([
            'name' => 'Fatima Ali',
            'email' => 'fatima@oceanview.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'hotel_id' => $hotel2->id,
            'is_active' => true,
        ]);
        $hotelAdmin2->assignRole('hotel-admin');
        $hotel2->update(['admin_id' => $hotelAdmin2->id]);
        echo "✓ Ocean View Resort created with admin (fatima@oceanview.com)\n";

        // Hotel 3: Royal Palace Inn
        $hotel3 = Hotel::create([
            'name' => 'Royal Palace Inn',
            'slug' => 'royal-palace-inn',
            'address' => '789 Heritage Avenue',
            'city' => 'Lahore',
            'state' => 'Punjab',
            'country' => 'Pakistan',
            'postal_code' => '54000',
            'phone' => '+92-42-11223344',
            'email' => 'info@royalpalace.com',
            'website' => 'https://royalpalace.com',
            'description' => 'Heritage hotel with traditional Pakistani hospitality',
            'is_active' => true,
            'created_by' => $superAdmin->id,
        ]);

        $hotelAdmin3 = User::create([
            'name' => 'Hassan Malik',
            'email' => 'hassan@royalpalace.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'hotel_id' => $hotel3->id,
            'is_active' => true,
        ]);
        $hotelAdmin3->assignRole('hotel-admin');
        $hotel3->update(['admin_id' => $hotelAdmin3->id]);
        echo "✓ Royal Palace Inn created with admin (hassan@royalpalace.com)\n";

        // Hotel 4: Mountain Peak Lodge (Inactive for testing)
        $hotel4 = Hotel::create([
            'name' => 'Mountain Peak Lodge',
            'slug' => 'mountain-peak-lodge',
            'address' => '321 Mountain Road',
            'city' => 'Murree',
            'state' => 'Punjab',
            'country' => 'Pakistan',
            'postal_code' => '47150',
            'phone' => '+92-51-99887766',
            'email' => 'info@mountainpeak.com',
            'website' => 'https://mountainpeak.com',
            'description' => 'Cozy lodge in the mountains',
            'is_active' => false, // Inactive hotel for testing
            'created_by' => $superAdmin->id,
        ]);

        $hotelAdmin4 = User::create([
            'name' => 'Sara Ahmed',
            'email' => 'sara@mountainpeak.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'hotel_id' => $hotel4->id,
            'is_active' => true,
        ]);
        $hotelAdmin4->assignRole('hotel-admin');
        $hotel4->update(['admin_id' => $hotelAdmin4->id]);
        echo "✓ Mountain Peak Lodge created (INACTIVE) with admin (sara@mountainpeak.com)\n";

        echo "\n";
        echo "========================================\n";
        echo "Users and Hotels Created Successfully!\n";
        echo "========================================\n";
        echo "\n";
        echo "SUPER ADMIN:\n";
        echo "  Email: superadmin@hotel.com\n";
        echo "  Password: password\n";
        echo "\n";
        echo "HOTEL ADMINS:\n";
        echo "  1. Grand Plaza Hotel - ahmed@grandplaza.com (password)\n";
        echo "  2. Ocean View Resort - fatima@oceanview.com (password)\n";
        echo "  3. Royal Palace Inn - hassan@royalpalace.com (password)\n";
        echo "  4. Mountain Peak Lodge (INACTIVE) - sara@mountainpeak.com (password)\n";
        echo "\n";
        echo "⚠️ IMPORTANT: Change all passwords in production!\n";
        echo "========================================\n";
    }
}
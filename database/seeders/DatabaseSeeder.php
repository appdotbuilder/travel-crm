<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Client;
use App\Models\TravelPackage;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create sample clients
        $clients = Client::factory(25)->create();
        
        // Create sample travel packages  
        $packages = TravelPackage::factory(15)->create();
        
        // Create sample bookings using existing clients and packages
        $existingClients = Client::all();
        $existingPackages = TravelPackage::all();
        
        // Create bookings with relationships to existing clients and packages
        Booking::factory(40)->create([
            'client_id' => fn() => $existingClients->random()->id,
            'travel_package_id' => fn() => $existingPackages->random()->id,
        ]);
    }
}

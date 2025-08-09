<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $properties = [
            [
                'title' => 'Modern Downtown Condo',
                'description' => 'Beautiful 2-bedroom condo in the heart of downtown with city views, hardwood floors, and modern amenities.',
                'price' => 450000.00,
                'address' => '123 Main Street, Apt 15B',
                'city' => 'New York',
                'state' => 'NY',
                'zip_code' => '10001',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'square_feet' => 1200,
                'property_type' => 'condo',
                'status' => 'available',
                'listing_date' => '2024-01-15'
            ],
            [
                'title' => 'Suburban Family Home',
                'description' => 'Spacious 4-bedroom house perfect for families, featuring a large backyard, garage, and quiet neighborhood.',
                'price' => 650000.00,
                'address' => '456 Oak Avenue',
                'city' => 'Austin',
                'state' => 'TX',
                'zip_code' => '73301',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'square_feet' => 2400,
                'property_type' => 'house',
                'status' => 'available',
                'listing_date' => '2024-01-20'
            ],
            [
                'title' => 'Luxury Townhouse',
                'description' => 'Elegant 3-bedroom townhouse with premium finishes, private patio, and access to community amenities.',
                'price' => 750000.00,
                'address' => '789 Pine Street',
                'city' => 'San Francisco',
                'state' => 'CA',
                'zip_code' => '94102',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'square_feet' => 1800,
                'property_type' => 'townhouse',
                'status' => 'pending',
                'listing_date' => '2024-01-10'
            ],
            [
                'title' => 'Cozy Studio Apartment',
                'description' => 'Perfect starter home or investment property. Compact studio with modern kitchen and bathroom.',
                'price' => 280000.00,
                'address' => '321 Elm Street, Unit 4A',
                'city' => 'Chicago',
                'state' => 'IL',
                'zip_code' => '60601',
                'bedrooms' => 0,
                'bathrooms' => 1,
                'square_feet' => 450,
                'property_type' => 'apartment',
                'status' => 'available',
                'listing_date' => '2024-01-25'
            ],
            [
                'title' => 'Prime Development Land',
                'description' => 'Excellent opportunity for developers. 2-acre lot in growing suburban area with utilities available.',
                'price' => 180000.00,
                'address' => '555 Country Road',
                'city' => 'Phoenix',
                'state' => 'AZ',
                'zip_code' => '85001',
                'bedrooms' => 0,
                'bathrooms' => 0,
                'square_feet' => 87120,
                'property_type' => 'land',
                'status' => 'available',
                'listing_date' => '2024-01-05'
            ],
            [
                'title' => 'Waterfront Estate',
                'description' => 'Stunning 5-bedroom estate with private beach access, boat dock, and panoramic water views.',
                'price' => 1250000.00,
                'address' => '888 Seaside Drive',
                'city' => 'Miami',
                'state' => 'FL',
                'zip_code' => '33101',
                'bedrooms' => 5,
                'bathrooms' => 4,
                'square_feet' => 4200,
                'property_type' => 'house',
                'status' => 'available',
                'listing_date' => '2024-01-01'
            ]
        ];

        foreach ($properties as $property) {
            Property::create($property);
        }
    }
}
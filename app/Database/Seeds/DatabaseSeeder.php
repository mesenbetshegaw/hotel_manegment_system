<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create default admin user
        $this->db->table('users')->insert([
            'username' => 'admin',
            'email' => 'admin@hotel.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'full_name' => 'System Administrator',
            'role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Create sample rooms
        $roomTypes = ['Standard', 'Deluxe', 'Suite', 'Executive Suite', 'Presidential Suite'];
        $roomNumbers = range(101, 120);
        
        foreach ($roomNumbers as $roomNumber) {
            $type = $roomTypes[array_rand($roomTypes)];
            $price = 0;
            
            switch($type) {
                case 'Standard':
                    $price = 1000;
                    break;
                case 'Deluxe':
                    $price = 2000;
                    break;
                case 'Suite':
                    $price = 3500;
                    break;
                case 'Executive Suite':
                    $price = 5000;
                    break;
                case 'Presidential Suite':
                    $price = 10000;
                    break;
            }
            
            $this->db->table('rooms')->insert([
                'room_number' => $roomNumber,
                'room_type' => $type,
                'price' => $price,
                'capacity' => rand(2, 4),
                'status' => 'available',
                'description' => 'Sample room description',
                'amenities' => 'WiFi, TV, Air Conditioning, Mini Bar',
                'floor' => floor($roomNumber / 100),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        // Create sample services
        $services = [
            ['service_name' => 'Restaurant', 'price' => 500, 'category' => 'Food & Beverage'],
            ['service_name' => 'Room Service', 'price' => 300, 'category' => 'Food & Beverage'],
            ['service_name' => 'Spa', 'price' => 1500, 'category' => 'Wellness'],
            ['service_name' => 'Gym Access', 'price' => 200, 'category' => 'Wellness'],
            ['service_name' => 'Laundry', 'price' => 250, 'category' => 'Housekeeping'],
            ['service_name' => 'Airport Transfer', 'price' => 800, 'category' => 'Transportation'],
            ['service_name' => 'Tour Guide', 'price' => 1200, 'category' => 'Activities'],
            ['service_name' => 'Swimming Pool', 'price' => 0, 'category' => 'Recreation'],
            ['service_name' => 'Parking', 'price' => 100, 'category' => 'Parking'],
            ['service_name' => 'Conference Room', 'price' => 3000, 'category' => 'Business']
        ];

        foreach ($services as $service) {
            $service['description'] = 'Sample service description';
            $service['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('services')->insert($service);
        }
    }
}
<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\RoboticsPart;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@robohub.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'approved',
            'employee_id' => 'EMP001',
            'department' => 'Administration',
        ]);

        // Create Sample Teacher
        User::create([
            'name' => 'Prof. Maria Santos',
            'email' => 'maria.santos@university.edu',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'status' => 'approved',
            'employee_id' => 'TEACH001',
            'department' => 'Engineering',
            'contact_number' => '+63-917-123-4567',
        ]);

        // Create Sample Students
        User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan.delacruz@student.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'approved',
            'student_id' => 'STU2024001',
            'department' => 'Computer Engineering',
            'contact_number' => '+63-917-234-5678',
        ]);

        User::create([
            'name' => 'Anna Reyes',
            'email' => 'anna.reyes@student.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'approved',
            'student_id' => 'STU2024002',
            'department' => 'Electronics Engineering',
            'contact_number' => '+63-917-345-6789',
        ]);

        // Pending User
        User::create([
            'name' => 'Pedro Garcia',
            'email' => 'pedro.garcia@student.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'pending',
            'student_id' => 'STU2024003',
            'department' => 'Mechanical Engineering',
            'contact_number' => '+63-917-456-7890',
        ]);

        // Sample Robotics Parts
        $parts = [
            [
                'part_code' => 'ARD-UNO-001',
                'name' => 'Arduino Uno R3',
                'description' => 'Microcontroller board based on the ATmega328P',
                'category' => 'Microcontrollers',
                'quantity_total' => 20,
                'quantity_available' => 20,
                'location' => 'Shelf A1',
                'price' => 450.00,
                'purchase_date' => '2024-01-15',
            ],
            [
                'part_code' => 'RPI-4B-002',
                'name' => 'Raspberry Pi 4 Model B',
                'description' => '8GB RAM Single Board Computer',
                'category' => 'Single Board Computers',
                'quantity_total' => 10,
                'quantity_available' => 10,
                'location' => 'Shelf A2',
                'price' => 3500.00,
                'purchase_date' => '2024-02-01',
            ],
            [
                'part_code' => 'SERVO-SG90-003',
                'name' => 'SG90 Micro Servo Motor',
                'description' => '9g micro servo with 180-degree rotation',
                'category' => 'Motors & Actuators',
                'quantity_total' => 50,
                'quantity_available' => 50,
                'location' => 'Drawer B1',
                'price' => 85.00,
                'purchase_date' => '2024-01-20',
            ],
            [
                'part_code' => 'SENS-ULT-004',
                'name' => 'HC-SR04 Ultrasonic Sensor',
                'description' => 'Distance measuring sensor module',
                'category' => 'Sensors',
                'quantity_total' => 30,
                'quantity_available' => 30,
                'location' => 'Drawer C1',
                'price' => 65.00,
                'purchase_date' => '2024-01-25',
            ],
            [
                'part_code' => 'MOT-DC-005',
                'name' => 'DC Geared Motor 12V',
                'description' => 'High torque DC motor with gearbox',
                'category' => 'Motors & Actuators',
                'quantity_total' => 25,
                'quantity_available' => 25,
                'location' => 'Shelf B1',
                'price' => 250.00,
                'purchase_date' => '2024-02-10',
            ],
            [
                'part_code' => 'LED-RGB-006',
                'name' => 'RGB LED Module',
                'description' => 'Full color LED with common cathode',
                'category' => 'LED & Display',
                'quantity_total' => 100,
                'quantity_available' => 100,
                'location' => 'Drawer D1',
                'price' => 15.00,
                'purchase_date' => '2024-01-18',
            ],
            [
                'part_code' => 'BATT-LI-007',
                'name' => 'LiPo Battery 3.7V 2000mAh',
                'description' => 'Rechargeable lithium polymer battery',
                'category' => 'Power Supply',
                'quantity_total' => 15,
                'quantity_available' => 15,
                'location' => 'Cabinet A',
                'price' => 350.00,
                'purchase_date' => '2024-02-05',
            ],
            [
                'part_code' => 'BREAD-830-008',
                'name' => 'Breadboard 830 Points',
                'description' => 'Solderless prototyping board',
                'category' => 'Components',
                'quantity_total' => 40,
                'quantity_available' => 40,
                'location' => 'Shelf C1',
                'price' => 120.00,
                'purchase_date' => '2024-01-22',
            ],
            [
                'part_code' => 'JUMP-MF-009',
                'name' => 'Jumper Wires M-F (40pcs)',
                'description' => 'Male to Female jumper wire set',
                'category' => 'Cables & Connectors',
                'quantity_total' => 60,
                'quantity_available' => 60,
                'location' => 'Drawer E1',
                'price' => 85.00,
                'purchase_date' => '2024-01-28',
            ],
            [
                'part_code' => 'SENS-TEMP-010',
                'name' => 'DHT22 Temperature & Humidity Sensor',
                'description' => 'Digital temperature and humidity sensor',
                'category' => 'Sensors',
                'quantity_total' => 20,
                'quantity_available' => 20,
                'location' => 'Drawer C2',
                'price' => 180.00,
                'purchase_date' => '2024-02-08',
            ],
        ];

        foreach ($parts as $part) {
            RoboticsPart::create($part);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Login: admin@robohub.com / password');
        $this->command->info('Teacher Login: maria.santos@university.edu / password');
        $this->command->info('Student Login: juan.delacruz@student.edu / password');
    }
}


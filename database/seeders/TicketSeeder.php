<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ticket;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tickets = [
            [
                'flight_number' => 'GA123',
                'airline' => 'Garuda Indonesia',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Bali (DPS)',
                'departure_time' => now()->addDays(1)->setTime(8, 0),
                'arrival_time' => now()->addDays(1)->setTime(10, 30),
                'price' => 1500000,
                'class_type' => 'Ekonomi',
                'available_seats' => 45,
            ],
            [
                'flight_number' => 'LQ456',
                'airline' => 'Citilink',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Surabaya (SUB)',
                'departure_time' => now()->addDays(2)->setTime(14, 15),
                'arrival_time' => now()->addDays(2)->setTime(15, 45),
                'price' => 850000,
                'class_type' => 'Ekonomi',
                'available_seats' => 23,
            ],
            [
                'flight_number' => 'ID789',
                'airline' => 'Batik Air',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Medan (KNO)',
                'departure_time' => now()->addDays(3)->setTime(10, 30),
                'arrival_time' => now()->addDays(3)->setTime(13, 15),
                'price' => 1200000,
                'class_type' => 'Bisnis',
                'available_seats' => 8,
            ],
            [
                'flight_number' => 'IW321',
                'airline' => 'Wings Air',
                'origin' => 'Denpasar (DPS)',
                'destination' => 'Lombok (LOP)',
                'departure_time' => now()->addDays(4)->setTime(16, 45),
                'arrival_time' => now()->addDays(4)->setTime(17, 30),
                'price' => 650000,
                'class_type' => 'Ekonomi',
                'available_seats' => 67,
            ],
            [
                'flight_number' => 'SJ654',
                'airline' => 'Sriwijaya Air',
                'origin' => 'Makassar (UPG)',
                'destination' => 'Jakarta (CGK)',
                'departure_time' => now()->addDays(5)->setTime(7, 0),
                'arrival_time' => now()->addDays(5)->setTime(8, 45),
                'price' => 950000,
                'class_type' => 'Ekonomi',
                'available_seats' => 34,
            ],
            [
                'flight_number' => 'QZ987',
                'airline' => 'AirAsia Indonesia',
                'origin' => 'Bandung (BDO)',
                'destination' => 'Yogyakarta (JOG)',
                'departure_time' => now()->addDays(6)->setTime(12, 0),
                'arrival_time' => now()->addDays(6)->setTime(13, 15),
                'price' => 450000,
                'class_type' => 'Ekonomi',
                'available_seats' => 12,
            ],
            [
                'flight_number' => 'JT246',
                'airline' => 'Lion Air',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Singapore (SIN)',
                'departure_time' => now()->addDays(7)->setTime(11, 30),
                'arrival_time' => now()->addDays(7)->setTime(14, 45),
                'price' => 2500000,
                'class_type' => 'Bisnis',
                'available_seats' => 15,
            ],
            [
                'flight_number' => 'GA135',
                'airline' => 'Garuda Indonesia',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Tokyo (NRT)',
                'departure_time' => now()->addDays(8)->setTime(9, 15),
                'arrival_time' => now()->addDays(8)->setTime(18, 30),
                'price' => 8500000,
                'class_type' => 'Eksekutif',
                'available_seats' => 3,
            ],
            [
                'flight_number' => 'EK789',
                'airline' => 'Emirates',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Dubai (DXB)',
                'departure_time' => now()->addDays(9)->setTime(2, 30),
                'arrival_time' => now()->addDays(9)->setTime(7, 15),
                'price' => 6500000,
                'class_type' => 'Bisnis',
                'available_seats' => 18,
            ],
            [
                'flight_number' => 'SQ456',
                'airline' => 'Singapore Airlines',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Sydney (SYD)',
                'departure_time' => now()->addDays(10)->setTime(13, 45),
                'arrival_time' => now()->addDays(10)->setTime(23, 30),
                'price' => 7500000,
                'class_type' => 'Ekonomi',
                'available_seats' => 28,
            ],
        ];

        foreach ($tickets as $ticket) {
            Ticket::create($ticket);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $cars = [
            [
                'name' => 'Civic',
                'brand' => 'Honda',
                'year' => 2022,
                'plate_number' => 'B1234XY',
                'color' => 'White',
                'price_per_day' => 65.00,
                'status' => 'AVAILABLE',
                'description' => 'A reliable and fuel-efficient sedan perfect for city drives. Comes with a modern infotainment system and advanced safety features.',
            ],
            [
                'name' => 'Corolla',
                'brand' => 'Toyota',
                'year' => 2023,
                'plate_number' => 'D5678AB',
                'color' => 'Black',
                'price_per_day' => 70.00,
                'status' => 'AVAILABLE',
                'description' => 'The legendary Toyota Corolla. Known for its outstanding reliability, smooth ride, and low maintenance costs.',
            ],
            [
                'name' => 'X5',
                'brand' => 'BMW',
                'year' => 2023,
                'plate_number' => 'F9012CD',
                'color' => 'Silver',
                'price_per_day' => 180.00,
                'status' => 'AVAILABLE',
                'description' => 'Luxury meets performance in the BMW X5 SUV. Powerful engine, premium interior, and cutting-edge technology.',
            ],
            [
                'name' => 'Tucson',
                'brand' => 'Hyundai',
                'year' => 2022,
                'plate_number' => 'G3456EF',
                'color' => 'Blue',
                'price_per_day' => 85.00,
                'status' => 'AVAILABLE',
                'description' => 'A stylish and spacious SUV with modern design and great fuel economy. Ideal for families and long road trips.',
            ],
            [
                'name' => 'Mustang',
                'brand' => 'Ford',
                'year' => 2023,
                'plate_number' => 'H7890GH',
                'color' => 'Red',
                'price_per_day' => 150.00,
                'status' => 'AVAILABLE',
                'description' => 'The iconic Ford Mustang. Experience the thrill of driving an American muscle car with its powerful V8 engine.',
            ],
            [
                'name' => 'Fortuner',
                'brand' => 'Toyota',
                'year' => 2022,
                'plate_number' => 'I2345IJ',
                'color' => 'Pearl White',
                'price_per_day' => 110.00,
                'status' => 'AVAILABLE',
                'description' => 'A tough and capable SUV that thrives both on and off the road. Perfect for adventure seekers and large groups.',
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}

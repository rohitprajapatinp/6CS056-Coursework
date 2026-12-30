<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts
        User::firstOrCreate(
            ['email' => 'admin@nepaltravel.test'],
            ['name' => 'Admin User', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        $user = User::firstOrCreate(
            ['email' => 'user@nepaltravel.test'],
            ['name' => 'Demo User', 'password' => Hash::make('password123'), 'role' => 'user']
        );

        // Categories
        $lakes = Category::firstOrCreate(['slug' => 'lakes'], ['name' => 'Lakes', 'description' => 'Peaceful lakes across Nepal.']);
        $trekking = Category::firstOrCreate(['slug' => 'trekking'], ['name' => 'Trekking', 'description' => 'Mountain trails and treks.']);
        $heritage = Category::firstOrCreate(['slug' => 'heritage'], ['name' => 'Heritage', 'description' => 'Temples and cultural sites.']);
        $wildlife = Category::firstOrCreate(['slug' => 'wildlife'], ['name' => 'Wildlife', 'description' => 'National parks and safaris.']);

        // Destinations
        $phewa = Destination::firstOrCreate(
            ['name' => 'Phewa Lake'],
            [
                'category_id' => $lakes->id,
                'location' => 'Pokhara',
                'province' => 'Gandaki',
                'latitude' => 28.2096,
                'longitude' => 83.9856,
                'best_season' => 'September to November',
                'description' => 'Popular lake in Pokhara known for boating and Annapurna views.',
            ]
        );

        $everest = Destination::firstOrCreate(
            ['name' => 'Everest Base Camp'],
            [
                'category_id' => $trekking->id,
                'location' => 'Solukhumbu',
                'province' => 'Koshi',
                'latitude' => 28.0026,
                'longitude' => 86.8528,
                'best_season' => 'March to May',
                'description' => 'Famous Himalayan trek leading to the base of Mount Everest.',
            ]
        );

        Destination::firstOrCreate(
            ['name' => 'Patan Durbar Square'],
            [
                'category_id' => $heritage->id,
                'location' => 'Lalitpur',
                'province' => 'Bagmati',
                'latitude' => 27.6727,
                'longitude' => 85.3253,
                'best_season' => 'All Year',
                'description' => 'Historic square known for Newari temples and Patan Museum.',
            ]
        );

        Destination::firstOrCreate(
            ['name' => 'Chitwan National Park'],
            [
                'category_id' => $wildlife->id,
                'location' => 'Chitwan',
                'province' => 'Bagmati',
                'latitude' => 27.5291,
                'longitude' => 84.3542,
                'best_season' => 'October to March',
                'description' => 'National park famous for jungle safaris and one-horned rhinos.',
            ]
        );

        // Sample reviews (only added if the table is empty)
        if (Review::count() === 0) {
            Review::create([
                'user_id' => $user->id,
                'destination_id' => $phewa->id,
                'rating' => 5,
                'comment' => 'Great sunset views and relaxing boat ride.',
            ]);

            Review::create([
                'user_id' => $user->id,
                'destination_id' => $everest->id,
                'rating' => 5,
                'comment' => 'Unforgettable trek with amazing mountain views.',
            ]);
        }
    }
}
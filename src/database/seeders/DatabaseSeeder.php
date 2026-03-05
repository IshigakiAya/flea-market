<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1人目のテストユーザー
        $testUser1 = User::factory()->create([
            'name' => 'Test User1',
            'email' => 'test@example.com',
            'password' => bcrypt('user1234'),
        ]);

        // 2人目のテストユーザー
        $testUser2 = User::factory()->create([
            'name' => 'Test User2',
            'email' => 'test2@example.com',
            'password' => bcrypt('user1234'),
        ]);

        // 3人目のテストユーザー
        $testUser3 = User::factory()->create([
            'name' => 'Test User3',
            'email' => 'test3@example.com',
            'password' => bcrypt('user1234'),
        ]);

        // 1人目の住所
        Address::factory()->create([
            'user_id' => $testUser1->id,
        ]);

        // 2人目の住所
        Address::factory()->create([
            'user_id' => $testUser2->id,
        ]);

        // 3人目の住所
        Address::factory()->create([
            'user_id' => $testUser3->id,
        ]);

        $this->call([
            CategoriesTableSeeder::class,
            ItemsTableSeeder::class,
        ]);
    }
}

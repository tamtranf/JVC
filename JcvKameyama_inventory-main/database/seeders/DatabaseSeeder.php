<?php

namespace Database\Seeders;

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
    // User::factory(10)->create();

    User::factory()->create([
      'name' => 'Test User',
      'email' => 'test@example.com',
    ]);

    $this->call([
      MTantoSeeder::class,
      MUneiHoujinSeeder::class,
      MShohinSeeder::class,
      MUneiHojinShiireKakakuSeeder::class,
      TShiireDempyoSeeder::class,
      TShiireMeisaiSeeder::class,
      MShiiresakiSeeder::class,
      MKyotenTempoSeeder::class,
    ]);
  }
}

<?php

namespace Database\Seeders;

use App\Models\MTanto;
use Illuminate\Database\Seeder;

class MTantoSeeder extends Seeder
{
  public function run(): void
  {
    // Create 10 test records
    MTanto::factory()->count(10)->create();

    // Create a specific test record
    MTanto::factory()->create([
      'user_id' => 'admin',
      'unei_hojin_cd' => '01',
      'kyoten_cd' => str_pad('MAIN_OFFICE', 30, ' '),
      'tantosha_sei' => 'Manager',
      'tantosha_mei' => 'Admin',
      'kengen_cd' => '99',
      'password' => '1234',
      'password_settei_ymd' => now(),
    ]);
  }
}

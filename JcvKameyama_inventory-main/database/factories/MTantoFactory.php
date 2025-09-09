<?php

namespace Database\Factories;

use App\Models\MTanto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MTantoFactory extends Factory
{
  protected $model = MTanto::class;

  public function definition(): array
  {
    $now = Carbon::now();

    return [
      'user_id' => Str::padLeft($this->faker->numberBetween(1000, 9999), 4, '0'),
      'unei_hojin_cd' => Str::padLeft($this->faker->numberBetween(1, 99), 2, '0'),
      'kyoten_cd' => $this->faker->regexify('[A-Z0-9]{30}'),
      'tantosha_sei' => substr($this->faker->lastName(), 0, 30),
      'tantosha_mei' => substr($this->faker->firstName(), 0, 8),
      'kengen_cd' => Str::padLeft($this->faker->numberBetween(1, 99), 2, '0'),
      'password' => '1234',
      'password_settei_ymd' => $this->faker->date(),

      // Registration info
      'toroku_ymd' => (int) $now->format('Ymd'),
      'toroku_hms' => (int) $now->format('His'),
      'toroku_user_id' => 'SYSTEM',

      // Update info
      'koshin_ymd' => (int) $now->format('Ymd'),
      'koshin_hms' => (int) $now->format('His'),
      'koshin_user_id' => 'SYSTEM',

      // Deletion info (default not deleted)
      'sakujo_ymd' => null,
      'sakujo_hms' => null,
      'sakujo_user_id' => null,
      'sakujo_flag' => 0,
    ];
  }
}

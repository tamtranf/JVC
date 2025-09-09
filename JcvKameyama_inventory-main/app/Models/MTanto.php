<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class MTanto extends Model
{
  use HasFactory;

  protected $table = 'm_tanto';
  protected $primaryKey = 'user_id';
  public $incrementing = false;
  protected $keyType = 'string';

  protected $fillable = [
    'user_id',
    'unei_hojin_cd',
    'kyoten_cd',
    'tantosha_sei',
    'tantosha_mei',
    'kengen_cd',
    'password',
    'password_settei_ymd',
    'toroku_ymd',
    'toroku_hms',
    'toroku_user_id',
    'koshin_ymd',
    'koshin_hms',
    'koshin_user_id',
    'sakujo_ymd',
    'sakujo_hms',
    'sakujo_user_id',
    'sakujo_flag',
  ];

  protected $casts = [
    'password_settei_ymd' => 'date',
    'toroku_ymd' => 'integer',
    'toroku_hms' => 'integer',
    'koshin_ymd' => 'integer',
    'koshin_hms' => 'integer',
    'sakujo_ymd' => 'integer',
    'sakujo_hms' => 'integer',
    'sakujo_flag' => 'integer',
  ];

  protected function setPasswordAttribute($value)
  {
    $this->attributes['password'] = Hash::make($value);
  }
}

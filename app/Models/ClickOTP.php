<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;


class ClickOTP extends Model
{

  use HasHashSlug;

  protected $table = 'user_click_otp';
  protected $fillable = [
    'nik',
    'ponsel',
    'type',
    'date_click',
  ];

  public const CACHE_TAG = 'opt-click';

  public function toArray()
  {
    $data = [
      'slug_path' => $this->slug_path,
      'nik' => $this->nik,
      'ponsel' => $this->ponsel,
      'type' => $this->type,
      'date_click' => $this->date_click,
      'created_at' => optional($this->created_at)->format('d M Y H:i'),
      'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
    ];
    return $data;
  }

}



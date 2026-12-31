<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class pengunjung extends Model implements HasMedia
{
    // use Notifiable;
  use HasHashSlug;
  use HasMediaTrait;

  protected $table = 'pengunjung';
  protected $fillable = [
    'id',
    'ip_address',
    'visited_at'
  ];

 
}

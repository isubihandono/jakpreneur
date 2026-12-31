<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PelatihanMundurPeserta extends Model
{
  use HasHashSlug;

  protected $table = 'pelatihan_mundur_peserta';
  protected $fillable = [
    'peserta_id',
    'pelatihan_mundur_id',
  ];
  
}
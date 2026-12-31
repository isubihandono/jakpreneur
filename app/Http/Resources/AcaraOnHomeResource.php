<?php

namespace App\Http\Resources;

use App\Models\Events;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class AcaraOnHomeResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    // return parent::toArray($request);

    $data = [
      'title' => "{$this->title} Event",
      'start' => $this->mulai,
    ];

    $acara = Events::select([
      'id',
      'nama_event',
      'nama_penyelenggara',
      'pendaftaran_mulai',
      'jadwal_pelaksanaan_selesai as selesai',
      'lokasi',
      'deskripsi_event',
    ])
    
    ->where(function($query){
      return $query->whereBetween('pendaftaran_mulai', array($this->mulai.'00.00.59', $this->mulai.'23.59.59'));
    })
    
    ->get();

    $data['children'] = $acara ? $acara->map(function ($item) {
      $mulai = new Carbon($item->mulai);
      $end = new Carbon($item->selesai);
      $check = Carbon::now()->between($mulai, $end);

      return [
        'slug_path' => $item->slug_path,
        'title' => $item->nama_event,
        'date' => Carbon::parse($item->pendaftaran_mulai)->format('d F Y'),
        // 'lokasi' => $item->lokasi,
        'description' => $item->deskripsi_event,
        'image' => $item->image_banner,
        'status' => $check ? 'running' : 'done'
      ];
    }) : [];

    return $data;
  }
}

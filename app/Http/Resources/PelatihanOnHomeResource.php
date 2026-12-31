<?php

namespace App\Http\Resources;

use App\Models\Events;
use App\Models\PltKolaborator;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PelatihanOnHomeResource extends JsonResource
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
      'title' => "{$this->title} Pelatihan",
      'start' => Carbon::parse($this->start)->format('Y-m-d'),
    ];

    $pelatihan = PltKolaborator::select([
      'id',
      'nama_pelatihan',
      'nama_penyelenggara',
      'tanggal_pelatihan',
      'tanggal_pelatihan_selesai as selesai',
      'lokasi_pelatihan',
      'keterangan_pelatihan',
    ])
    ->where('tanggal_pelatihan', $this->start)
    ->get();

    $data['children'] = $pelatihan ? $pelatihan->map(function ($item) {
      $start = new Carbon($item->start);
      $end = new Carbon($item->selesai);
      $check = Carbon::now()->between($start, $end);

      return [
        'slug_path' => $item->slug_path,
        'title' => $item->nama_pelatihan,
        'date' => Carbon::parse($item->tanggal_pelatihan)->format('d F Y'),
        // 'lokasi' => $item->lokasi,
        'description' => $item->keterangan_pelatihan,
        'image' => $item->image_banner,
        'status' => $check ? 'running' : 'done'
      ];
    }) : [];

    return $data;
  }
}

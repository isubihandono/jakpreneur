<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class RefPertanyaanFasilitasInfoResource extends JsonResource
{
  /**
   * Transform the resource into an array
   *
   * @param \Illuminate\Http\Request $request
   * @return array
   *
   */

   public function toArray($request)
   {
    // dd($this);
    $data = [
      'slug_path' => $this->slug_path,
      'kategori' => $this->kategori,
      'nama_kategori' => $this->nama_kategori,
      'tahun' => $this->tahun,
      'pertanyaan' => $this->pertanyaan,
      'jenis_jawaban' => $this->jenis_jawaban,
      'pilihan' => $this->pilihan ? explode(",",$this->pilihan) : null,
      'can_view' => $this->can_view,
      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,

    ];
    return $data;
   }
}


?>
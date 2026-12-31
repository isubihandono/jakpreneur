<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PendampinganRequestPendampingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

      $data = [
        'id' => $this->id,
        'slug_path' => $this->slug_path,
        'peserta_id' => $this->peserta_id,
        'pendampingan_jenis_id' => $this->pendampingan_jenis_id,
        'jenis_lainnya' => $this->jenis_lainnya,
        'deskripsi' => $this->deskripsi,
        'status' => $this->status,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        'peserta' => new ProfilPesertaInfoResource($this->peserta),
        'jenis' => new PendampinganJenisResource($this->jenis),
        'response' => new PendampinganResponseOnlyResource($this->response),
      ];
      return $data;
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPemodalanIntegrasiResource extends JsonResource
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
        'nomor_pengajuan' => $this->nomor_pengajuan,
        'tanggal_pengajuan' => $this->tanggal_pengajuan,
        'nominal_pengajuan' => $this->nominal_pengajuan,
        'tenor_pengajuan' => $this->tenor_pengajuan,
        'peserta_perizinan_id' => $this->peserta_perizinan_id,
        'investor_id' => $this->investor_id,
        'nominal_approval' => $this->nominal_approval,
        'tenor_approval' => $this->tenor_approval,
        'status_pemodalan' => $this->status_pemodalan,
        'tanggal_pencairan' => $this->tanggal_pencairan,
        'jenis_pemodalan' => $this->jenis_pemodalan,
        'remarks' => $this->remarks,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      ];
      $data['peserta'] = new ProfilPesertaInfoResource($this->peserta);
      $data['investor'] = $this->investor;
      $data['statusPemodalan'] = collect($this->statusPemodalan)->filter(function($row){
        return $row->status != null;
      })->sortByDesc('kode')->first();
      return $data;
    }
}

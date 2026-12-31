<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaEventSudahResource extends JsonResource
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
        'nik' => $this->nik,
        'nama' => $this->nama,
        'ponsel' => $this->ponsel,
        'jenis_kelamin' => $this->jenis_kelamin,
        'tempat_lahir' => $this->tempat_lahir,
        'tgl_lahir' => $this->tgl_lahir,
        'agama' => $this->agama,
        'status_kawin' => $this->status_kawin,
        'status_keluarga' => $this->status_keluarga,
        'pendidikan' => $this->pendidikan,
        'pekerjaan' => $this->pekerjaan,
        'alamat' => $this->alamat,
        'alamat_usaha' => $this->alamat_usaha,
        'nama_usaha' => $this->nama_usaha,
        'jenis_usaha' => $this->jenisUsaha,

        'skpd_pembina' => $this->skpd_pembina,
        'event_id' => $this->event_id,
        'terdaftar_pkt' => $this->terdaftar_pkt,
        'created_by' => $this->created_by,
        'stakeholder_id' => $this->stakeholder_id,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'profil_usaha_id' => $this->profil_usaha_id,
        'is_validated' => $this->is_validated,
        'catatan_validasi' => $this->catatan_validasi,
        'validated_by' => $this->validated_by,
        'total_omset' => $this->sum_omset,
        'total_trx' => $this->sum_trx,
        'indicator' => new EventPesertaIndikatorResource($this->pesertaIndikator),
        'event' => new EventsAkanResource($this->event),

      ];
        return $data;
    }
}

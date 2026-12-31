<?php

namespace App\Http\Resources;

use Composer\EventDispatcher\Event;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaEventListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      // dd($this->);
      $data = [
        'id' => $this->id,
        'slug_path' => $this->slug_path,
        'peserta_slug' => $this->peserta->slug_path,
        'nik' => $this->nik,
        'nama' => $this->nama,
        'ponsel' => $this->ponsel,
        // 'jenis_kelamin' => $this->jenis_kelamin,
        // 'tempat_lahir' => $this->tempat_lahir,
        // 'tgl_lahir' => $this->tgl_lahir,
        // 'agama' => $this->agama,
        // 'status_kawin' => $this->status_kawin,
        // 'status_keluarga' => $this->status_keluarga,
        // 'pendidikan' => $this->pendidikan,
        // 'pekerjaan' => $this->pekerjaan,
        // 'alamat' => $this->alamat,
        // 'alamat_usaha' => $this->alamat_usaha,
        // 'nama_usaha' => $this->nama_usaha,
        // 'jenis_usaha' => $this->jenisUsaha,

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
        'indicator' => $this->pesertaIndikators,
        // 'event' => new EventsAkanResource($this->event),
        'skpd' => new SkpdResource($this->skpd),
        // 'profil_usaha' => new ProfilUsahaResource($this->profilUsaha),
        //'profil_usaha' => new UserProfilUsahaResource($this->profilUsaha),
        'peserta_id' => $this->peserta ? $this->peserta->id : null,
        'can_input_indikator' => $this->can_input_indikator,
        'is_tugas' => $this->is_tugas,
        'total_indikator' => $this->totalIndikator,
        'user_reaktivasi' => $this->userReaktivasi,
        'nama_komersil' => $this->nama_komersil,
        'alamat_usaha' => $this->alamat_usaha,
        'jenis_usaha' => $this->jenis_usaha
      ];
      $pemasaran = $this->peserta->eventPemasaran;
      $data['pemasaran'] = $pemasaran ? $pemasaran->where('is_validated', 1)->count() : null;
      $pks = $this->peserta->kelompokSasarans->where('active', true)->first();
      $pendamping = optional($pks)->pendamping;
      $data['pendamping'] = $pendamping ? new PendampingInfoResource($pendamping) : null;
      $pesertaIndikator = $this->pesertaIndikator;
      $data['indicator'] = $pesertaIndikator ? $this->pesertaIndikator : null;

      return $data;
    }
}

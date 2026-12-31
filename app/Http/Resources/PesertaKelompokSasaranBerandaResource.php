<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PesertaKelompokSasaranBerandaResource extends JsonResource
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
        'kelompok_sasaran_id' => $this->kelompok_sasaran_id,
        'periode' => $this->periode,
        'active' => $this->active,
        'status' => $this->status,
        'profil_id' => $this->profil_id,
        'profil_type' => $this->profil_type,
        'can_edit' => $this->can_edit,
        'can_delete' => $this->can_delete,
        'tahapan_terakhir' => $this->tahapan_terakhir,
        'urutan_tahapan' => $this->urutan_tahapan,
        'urutan_tahapan_terakhir' => $this->urutan_tahapan_terakhir,
        'is_ganti_kelompok_sasaran' => $this->is_ganti_kelompok_sasaran,
        'pendamping_id'=>$this->pendamping_id,
        'pendamping_pengganti_id'=>$this->pendamping_pengganti_id,
        'kasatpel_id'=> optional($this->pendamping)->kasatpel_id,
        'kasatpel_pengganti_id'=>$this->kasatpel_pengganti_id,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      ];
      $data['profil'] = $this->profil ? $this->profil->toArray() : [];
      $data['kelompok_sasaran'] = $this->kelompokSasaran ? $this->kelompokSasaran->toArray() : [];
      $data['peserta_tahapan'] = PesertaTahapanInfoResource::collection($this->pesertaTahapans);
      // $data['peserta_tahapan'] = $this->pesertaTahapans ? $this->pesertaTahapans->toArray() : [];
      // $data['pendamping'] = optional($this->pendamping)->toArray();
      $data['pendamping'] = new PendampingInfoResource($this->pendamping);
      $kasatpel = optional($this->pendamping)->kasatpel;
      if (optional($kasatpel)->sedang_digantikan) {
        $kasatpel = $kasatpel->plt;
        $kasatpel->nama = '(Plt.) '. $kasatpel->nama;
      }
      // $data['kasatpel'] = optional(optional($this->pendamping)->kasatpel)->toArray();
      // $data['kasatpel'] =optional($kasatpel)->toArray();
      $data['kasatpel'] =new KasatpelInfoResource($kasatpel);
      // $data['pelatihan'] = optional($this->pesertaPelatihans)->toArray(); //satu peserta kelompok sasaran hanya boleh ikut satu pelatihan
      // $data['pelatihan_kolaborator'] = optional($this->pesertaPelatihanKolabs)->toArray(); //satu peserta kelompok sasaran hanya boleh ikut satu pelatihan kolabs
      // $data['pelatihan_antrian'] = optional($this->pesertaPelatihanAntrians)->toArray(); //satu peserta kelompok sasaran hanya boleh ikut satu antrian pelatihan
      // $data['perizinan'] = optional($this->perizinan)->toArray();
      // $data['ganti_kelompok_sasaran'] = optional($this->gantiKelompokSasaran)->toArray();
      // $data['peserta'] = $this->profilPeserta ? [
      //   'id' => $this->profilPeserta->id,
      //   'slug_path' => $this->profilPeserta->slug_path,
      //   // 'ktp_jakarta' => $this->profilPeserta->ktp_jakarta,
      //   'skpd_id' => $this->profilPeserta->skpd_id,
      //   'nama' => $this->profilPeserta->nama,
      //   'nik' => $this->profilPeserta->nik,
      //   // 'email' => $this->profilPeserta->email,
      //   // 'ponsel' => $this->profilPeserta->ponsel,
      //   // 'alamat' => $this->profilPeserta->alamat,
      //   // 'kecamatan' => $this->profilPeserta->kecamatan,
      //   // 'photo' => $this->profilPeserta->photo,
      //   // 'status_kawin' => $this->profilPeserta->status_kawin,
      //   'skpd' => $this->profilPeserta->skpd,
      //   'is_have_usaha' => $this->profilPeserta->is_have_usaha,
      //   // 'can_view' => $this->profilPeserta->can_view,
      //   // 'can_edit' => $this->profilPeserta->can_edit,
      //   // 'can_delete' => $this->profilPeserta->can_delete,
      //   // 'created_at' => $this->profilPeserta->created_at->format('d M Y H:i'),
      // ] : null;
      $data['peserta'] = new PesertaIndexResource($this->profilPeserta);
      return $data;
    }
}

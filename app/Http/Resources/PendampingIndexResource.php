<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PendampingIndexResource extends JsonResource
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
        'idphl' => $this->idphl,
        'skpd_id' => $this->skpd_id,
        'kasatpel_id' => $this->kasatpel_id,
        'nik'=> $this->nik,
        'kk'=> $this->kk,
        'nama' => $this->nama,
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'alamat' => $this->alamat,
        'tgl_mulai' => optional($this->tgl_mulai)->formatLocalized('%d %B %Y'),
        'tgl_selesai' => optional($this->tgl_selesai)->formatLocalized('%d %B %Y'),
        'jenis_kelamin'=> $this->jenis_kelamin,
        'tempat_lahir'=> $this->tempat_lahir,
        'tgl_lahir'=> optional($this->tgl_lahir)->formatLocalized('%d %B %Y'),
        'agama'=> $this->agama,
        'status_kawin'=> $this->status_kawin,
        'status_keluarga'=> $this->status_keluarga,
        'pendidikan'=> $this->pendidikan,
        'pekerjaan'=> $this->pekerjaan,
        'kewarganegaraan'=> $this->kewarganegaraan,
        'no_rt'=> $this->no_rt,
        'no_rw'=> $this->no_rw,
        'kelurahan'=> $this->kelurahan,
        'kecamatan'=> $this->kecamatan,
        'kabupaten'=> $this->kabupaten,
        'provinsi'=> $this->provinsi,
        'kode_pos'=> $this->kode_pos,
        'domisili_ktp'=> $this->domisili_ktp,
        'domisili_alamat'=> $this->domisili_alamat,
        'domisili_rt'=> $this->domisili_rt,
        'domisili_rw'=> $this->domisili_rw,
        'domisili_kelurahan'=> $this->domisili_kelurahan,
        'domisili_kecamatan'=> $this->domisili_kecamatan,
        'domisili_kabupaten'=> $this->domisili_kabupaten,
        'domisili_provinsi'=> $this->domisili_provinsi,
        'domisili_kodepos'=> $this->domisili_kodepos,
        'filled' => $this->filled,
        'kuota_peserta' => $this->kuota_peserta,
        'kuota_peserta_old' => $this->kuota_peserta_old,
        'active' => $this->active,
        'has_photo' => $this->has_photo,
        'photo_path' => $this->photo_path,
        'thumbnail_photo_path' => $this->thumbnail_photo_path,
        'photo' => $this->photo,
        'can_view' => $this->can_view,
        'can_edit' => $this->can_edit,
        'can_delete' => $this->can_delete,
        'secret' => $this->secret,
        'nama_skpd' => $this->nama_skpd,
        'kode_skpd' => $this->kode_skpd,
        'jumlah_peserta' => $this->jumlah_peserta,
        'jumlah_peserta_old' => $this->jumlah_peserta_old,
        'sisa_kuota' => $this->sisa_kuota,
        'sisa_kuota_old' => $this->sisa_kuota_old,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        'ktp_jakarta' => $this->ktp_jakarta,
        // 'kpi' => $this->kpi ? new KpiResource($this->kpi) : [],
      ];

      $data['skpd'] = $this->skpd ? new SkpdResource($this->skpd): [];

      $data['kpi'] = $this->kpi ? new KpiResource($this->kpi): [];
      $kasatpel = $this->kasatpel;
      if (optional($kasatpel)->sedang_digantikan) {
        $kasatpel = $kasatpel->plt;
        $kasatpel->nama = '(Plt.) ' . $kasatpel->nama;
      }
      $data['kasatpel'] = $kasatpel ? new KasatpelInfoResource($kasatpel) :  null;
      return $data;
    }
}

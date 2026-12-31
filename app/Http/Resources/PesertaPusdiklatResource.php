<?php

namespace App\Http\Resources;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaPusdiklatResource extends JsonResource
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
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'nama' => $this->nama,
        'kecamatan' => !$this->ktp_jakarta ? ($this->ref_kecamatan()->first() ? $this->ref_kecamatan()->first()->nama : $this->kecamatan) : $this->kecamatan,
        'kabupaten' => !$this->ktp_jakarta ? ($this->ref_kabupaten()->first() ? $this->ref_kabupaten()->first()->nama : $this->kabupaten) : $this->kabupaten,
        'photo' => $this->photo,
        'is_have_usaha' => $this->is_have_usaha,
        'active' => $this->active,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'alamat' => $this->alamat,
        'jenis_usaha' => $this->jenis_usaha,
        'nib' => $this->nib ? : 'belum ada Nib',
        'verified' => $this->verified ? 'ya' : 'Tidak',
        'mulai_beroperasi' => $this->mulai_beroperasi ? Carbon::parse($this->mulai_beroperasi)->format('d-m-Y') : '',
        'selisih' => $this->selisih,
        'omset' => $this->omset,
      ];
      // $alamat = $this->alamat_usaha ? "{$this->alamat_usaha}," : null;
      $pks = $this->kelompokSasarans()->where('active', true)->first();
      if (!$pks) $pks = $this->kelompokSasarans()->orderBy('created_at', 'DESC')->first();
      $usaha = $this->profilUsaha();
      $data['nama_usaha'] = $usaha ? $usaha->pluck('nama_usaha') : null;
      $data['skpd'] = $this->skpd ? new SkpdMinResource($this->skpd) : null;
      $pendamping = optional($pks)->pendamping;
      $kasatpel = optional($pendamping)->kasatpel;
      $data['pendamping'] = $pendamping ? new PendampingInfoResource($pendamping) : null;
      $data['kasatpel'] = $kasatpel ? new KasatpelInfoResource($kasatpel) : null;
      // $data['usaha_online'] = !$this->alamatUsahaOnline->isEmpty() ? AlamatUsahaOnlineResource::collection($this->alamatUsahaOnline) : [];
      return $data;
    }
}


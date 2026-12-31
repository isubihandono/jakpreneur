<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProfilUsahaResource extends JsonResource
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
        'user_id' => $this->user_id,
        'peserta_id' => $this->peserta_id,
        'jenis_usaha' => $this->jenis_usaha,
        'status_badan_usaha' => $this->status_badan_usaha,
        'nama_usaha' => $this->nama_lengkap_perusahaan,
        'nama_komersil' => $this->nama_komersil,
        'nib' => $this->nib,
        'modal_usaha' => $this->modal_usaha,
        'mulai_beroperasi' => Carbon::parse($this->mulai_beroperasi)->format('d M Y'),
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'no_rt' => $this->no_rt,
        'no_rw' => $this->no_rw,
        'alamat_usaha' => $this->alamat_rumah == 1 ? 'Kelurahan ' . ucfirst(strtolower($this->user->profil->kelurahan)) . ' Kecamatan ' . ucfirst(strtolower($this->user->profil->kecamatan)) . ' Kabupaten/Kota ' . ucfirst(strtolower($this->user->profil->Kabupaten)) . ' Provinsi ' . ucfirst(strtolower($this->user->profil->provinsi)) : $this->alamat_usaha,
        'npwp' => $this->npwp,
        'operasional_usaha' => $this->operasional_usaha,
        'verifikasi' => $this->verifikasi,
        'created_at' => $this->created_at,
        'tahapans' => $this->user->profilPeserta->tahapans,
        'qris' => $this->qrisDetail,
        'produk' => $this->produk,
        'rating' => $this->rating,
        'users' => new UserOnlyResource($this->user),
        'kelurahan' => $this->user->profil->kelurahan,
        'kecamatan' => $this->user->profil->kecamatan,
        'kabupaten' => $this->user->profil->kabupaten,
        'provinsi' => $this->user->profil->provinsi,
        'skpd' => $this->user->profilPeserta->skpd,
        'geotagging' => $this->geotagging,
        'ikut_pemasaran' => $this->ikut_pemasaran
      ];
      //$pemasaran = $this->eventPemasaran;
      //$data['pemasaran'] = $pemasaran ? $pemasaran->where('is_validated', 1)->count() : null;
      // dd($this->qrisDetail());
      // $data['websites'] = $this->websites ? collect(json_decode($this->websites))->map(function($web){
      //   return [
      //     "slug_path" => $web->slug_path,
      //     "jenis" => $web->jenis ? [
      //       "nama" => $web->jenis ? $web->marketType()->first()->nama : null,
      //       "icon" => $web->jenis ? $web->marketType()->first()->code.'.png' : null,
      //       "desc" => $web->jenis ? $web->marketType()->first()->description : null,
      //     ] : [],
      //     "url" => $web->url,
      //     "nama" => $web->nama
      //   ];
      // }) : [];
      // $data['profil'] = $this->user->profil;


      return $data;
    }
}
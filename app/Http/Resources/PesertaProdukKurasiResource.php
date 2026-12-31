<?php

namespace App\Http\Resources;

use App\Models\GeneralReferensi;
use App\Models\V2\ProfilUsaha;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaProdukKurasiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      $profil_usaha = ProfilUsaha::select([
        \DB::raw("to_char(users_profil_usaha.mulai_beroperasi, 'dd-mm-yyyy') as tgl_mulai_usaha"),
        'omset',
        'users_profil_usaha.ponsel',
        \DB::raw("(select url from alamat_usaha_online where verifikasi=1 and url like '%instagram%' and profil_usaha_id = users_profil_usaha.id and rownum=1) as media_sosial")
      ])->where('users.username', $this->peserta->nik)->join('users', 'users.id','=','users_profil_usaha.user_id')->first();
      $data = [
        'id' => $this->id,
        'slug_path' => $this->slug_path,

        'peserta' => $this->peserta ? new PesertaKurasiResource($this->peserta) : null,
    
        'detail' => $this->detail ? PesertaKurasiDetailResource::collection($this->detail) : [],

        'profil_usaha' => $profil_usaha
       
      ];

   //  dd($data);
     
      $refs = GeneralReferensi::where('code', $this->status_kurasi)->where('jenis_referensi', 20)->first();
      $data['status_kurasi'] = $refs ? [
        'nama' => $refs->nama,
        'deskripsi' => $refs->description
      ] : [];
     
     

      return $data;
    }
}

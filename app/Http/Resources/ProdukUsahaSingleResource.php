<?php

namespace App\Http\Resources;

use App\Models\V2\ProfilUsaha;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdukUsahaSingleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      $b=$this->profilUsaha->user_id;
      $a = ProfilUsaha::select([
        'users.id as user_id',
        'ref_skpd.nama as nama_skpd'
      ])->join('users','users_profil_usaha.user_id','=','users.id')
      ->join('profil_peserta','users.username','=','profil_peserta.nik')
      ->join('ref_skpd','profil_peserta.skpd_id','=','ref_skpd.id')->where('users.id', $b)->first();

      $data = [
        'id' => $this->id,
        'nama_skpd' => $a->nama_skpd,
        'slug_path' => $this->slug_path,
        'nama_produk' => $this->nama_produk,
        'harga_asli' => $this->harga_asli,
        'harga_diskon' => $this->harga_diskon,
        'diskon_persen' => $this->diskon_persen,
        'deskripsi' => $this->deskripsi,
        'status' => $this->status,
        'profil_usaha' => $this->profilUsaha ? new UserProfilUsahaMinResource($this->profilUsaha) : null,
        // 'poto' => $this->foto->where('filename', '!=', null)->first(),
        'poto' => $this->foto,
        // 'poto' => $this->foto->map(function ($que){
        //     $res = $que->where('filename', '!=', null)->first();
        //     return $res;
        // })
      ];
      
      $photos = $this->has_photo ? $this->verified_photos : [];
      // $photos = $this->has_photo ? $this->verified_photos : collect([]);
      $data['photos'] = !$photos->isEmpty() ? FotoProdukUsahaResource::collection($photos) : [];
      $data['image'] = !$photos->isEmpty() ? $photos->first()->image_url_large : [];
      
      $data['has_diskon'] = (bool)$this->harga_diskon;

      return $data;
    }
}

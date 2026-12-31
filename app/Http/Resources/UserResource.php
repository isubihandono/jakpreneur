<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
      'username' => $this->username,
      'name' => $this->name,
      'alamat' => $this->alamat,
      'email' => $this->email,
      'ponsel' => $this->ponsel,
      'email_verified_at' => $this->email_verified_at,
      'active' => $this->active,
      'profil_type' => $this->profil_type,
      'profil_id' => $this->profil_id,
      'locale' => $this->locale,
      'timezone' => $this->timezone,
      'last_access_at' => (string) $this->last_access_at,
      'created_at' => (string) $this->created_at,
      'updated_at' => (string) $this->updated_at,
      'partisipan_seleksi' => $this->partisipan_seleksi,

      'avatar' => $this->avatar,
      'roles' => $this->roles,

      'can_edit' => $this->can_edit,
      'can_delete' => $this->can_delete,
    ];

    $data['profil'] = $this->profil_type === 'App\Models\ProfilPeserta' ? new ProfilPesertaMinimumResource($this->profil) : $this->profil;


    return $data;
  }
}

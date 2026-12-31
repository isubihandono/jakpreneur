<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserQrisResource extends JsonResource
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
        'profil_usaha_id' => $this->profil_usaha_id,
        'user_id' => $this->user_id,
        'identification_number' => $this->identification_number,
        'name_bank' => $this->name_bank,
        'account_holder_info' => $this->account_holder_info,
        'account_holder_name' => $this->account_holder_name,
        'name_business_type' => $this->name_business_type,
        'name_business_criteria' => $this->name_business_criteria,
        'account_number' => $this->account_number,
        'verified' => $this->verified,
        'rejected' => $this->rejected,
        'verified_at' => $this->verified_at,
        'rejected_at' => $this->rejected_at,
        'url_qris' => $this->url_qris,
        'owner_phone_number' => $this->owner_phone_number,
        'last_check_at' => $this->last_check_at,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
        'status' => $this->setStatusVerifikasi($this->verified, $this->rejected)
      ];
      $data['user']            = $this->user;
      $data['profil_usaha']    = $this->usaha;
      $data['has_upload']      = $this->has_upload;
      $data['has_image']       = $this->has_image;
      $data['has_file']        = $this->has_file;
      $data['image_url']       = $this->image_url;
      $data['image_url_large'] = $this->image_url_large;
      $data['file_url']        = $this->file_url;
      $data['file_name']       = $this->file_name;
      return $data;
    }

    function setStatusVerifikasi($verified, $rejected) {
      if($this->verified == 0 && $this->rejected == 0) {
        return 'Menunggu Verifikasi';
      } else if($this->verified == 1) {
        return 'Approved';
      } else if($this->rejected == 1) {
        return 'Rejected';
      } else {
        return 'no status';
      }
    }
}

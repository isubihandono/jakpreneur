<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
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
        'name' => $this->name,
        'order_' => $this->order_,
        'order' => $this->order_,
        'menu' => $this->menu,
        'home' => $this->home,
        'dashboard' => $this->dashboard,
        'display_name' => $this->display_name,
        'description' => $this->description,
        'can_edit' => $this->can_edit,
        'can_delete' => $this->can_delete,
        'created_at' => optional($this->created_at)->format('d M Y H:i'),
        'updated_at' => optional($this->updated_at)->format('d M Y H:i'),
      ];
      return $data;
    }
}

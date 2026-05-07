<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'parent_id'         => $this->parent_id,
            'position'          => $this->position,
            'is_in_main_menu'   => $this->is_in_main_menu,
            'is_in_footer_menu' => $this->is_in_footer_menu,
            'meta_description'  => $this->meta_description,
            'status'            => $this->status,
        ];
    }
}

<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ContentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'       => $this->id,
            'page_id'  => $this->page_id,
            'position' => $this->position,
            'type'     => $this->type?->value,
            'title'    => $this->title,
            'subtitle' => $this->subtitle,
            'body'     => $this->body,
            'caption'  => $this->caption,
            'metadata' => $this->metadata_json,
            'media'    => $this->getMedia('main_image')->map(fn ($m) => $m->getFullUrl()),
            'gallery'  => $this->getMedia('gallery_images')->map(fn ($m) => $m->getFullUrl()),
        ];
    }
}

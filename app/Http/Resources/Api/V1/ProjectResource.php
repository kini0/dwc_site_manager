<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'slug'       => $this->slug,
            'status'     => $this->status?->value,
            'type'       => $this->type ? [
                'code'  => $this->type->code,
                'label' => $this->type->label,
            ] : null,
            'company'    => $this->company ? [
                'id'         => $this->company->id,
                'legal_name' => $this->company->legal_name,
            ] : null,
            'project_manager' => $this->projectManager ? [
                'id'        => $this->projectManager->id,
                'full_name' => $this->projectManager->full_name,
            ] : null,
            'started_at'         => $this->started_at?->toDateString(),
            'target_delivery_at' => $this->target_delivery_at?->toDateString(),
            'created_at'         => $this->created_at?->toIso8601String(),
        ];
    }
}

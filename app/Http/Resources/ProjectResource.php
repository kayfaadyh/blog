<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title'        => $this->title,
            'slug'         => $this->slug,
            'summary'      => $this->short_description,
            'thumbnail'    => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'category'     => $this->category,
            'technologies' => $this->technologies->pluck('name'),
            'project_date' => $this->project_date,
        ];
    }
}

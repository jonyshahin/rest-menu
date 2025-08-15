<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'base_price' => $this->base_price,
            'tags' => $this->tags_json ?? [],
            'images' => $this->getMedia('item_images')->map(fn($m) => $m->getUrl()),
            'variants' => $this->whenLoaded('variants', fn() => $this->variants->map(fn($v) => [
                'name' => $v->name,
                'price_delta' => $v->price_delta,
                'sku' => $v->sku,
                'is_default' => $v->is_default
            ])),
        ];
    }
}

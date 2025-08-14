<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Task;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use App\Http\Resources\Api\V1\User\MinimalUserResource;

class CmsTaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'user' => $this->whenLoaded(
                'user',
                fn () => new MinimalUserResource($this->user)
            ),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}

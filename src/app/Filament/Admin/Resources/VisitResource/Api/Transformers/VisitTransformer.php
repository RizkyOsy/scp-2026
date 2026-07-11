<?php
namespace App\Filament\Admin\Resources\VisitResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Visit;

/**
 * @property Visit $resource
 */
class VisitTransformer extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->resource->toArray();
    }
}

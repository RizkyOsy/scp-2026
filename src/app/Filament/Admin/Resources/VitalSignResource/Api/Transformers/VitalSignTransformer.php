<?php
namespace App\Filament\Admin\Resources\VitalSignResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\VitalSign;

/**
 * @property VitalSign $resource
 */
class VitalSignTransformer extends JsonResource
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

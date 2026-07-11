<?php
namespace App\Filament\Admin\Resources\MedicineResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Medicine;

/**
 * @property Medicine $resource
 */
class MedicineTransformer extends JsonResource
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

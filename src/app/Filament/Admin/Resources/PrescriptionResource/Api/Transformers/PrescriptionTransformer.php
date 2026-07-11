<?php
namespace App\Filament\Admin\Resources\PrescriptionResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Prescription;

/**
 * @property Prescription $resource
 */
class PrescriptionTransformer extends JsonResource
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

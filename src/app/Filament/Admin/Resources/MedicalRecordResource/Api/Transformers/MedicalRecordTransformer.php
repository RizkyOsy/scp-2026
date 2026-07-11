<?php
namespace App\Filament\Admin\Resources\MedicalRecordResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\MedicalRecord;

/**
 * @property MedicalRecord $resource
 */
class MedicalRecordTransformer extends JsonResource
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

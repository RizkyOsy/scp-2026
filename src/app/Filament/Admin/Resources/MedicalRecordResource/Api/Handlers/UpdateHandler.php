<?php
namespace App\Filament\Admin\Resources\MedicalRecordResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Admin\Resources\MedicalRecordResource;
use App\Filament\Admin\Resources\MedicalRecordResource\Api\Requests\UpdateMedicalRecordRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = MedicalRecordResource::class;

    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update MedicalRecord
     *
     * @param UpdateMedicalRecordRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateMedicalRecordRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}
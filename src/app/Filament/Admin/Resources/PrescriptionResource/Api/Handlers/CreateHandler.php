<?php
namespace App\Filament\Admin\Resources\PrescriptionResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Admin\Resources\PrescriptionResource;
use App\Filament\Admin\Resources\PrescriptionResource\Api\Requests\CreatePrescriptionRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = PrescriptionResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Prescription
     *
     * @param CreatePrescriptionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreatePrescriptionRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}
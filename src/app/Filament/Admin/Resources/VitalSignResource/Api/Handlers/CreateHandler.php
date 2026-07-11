<?php
namespace App\Filament\Admin\Resources\VitalSignResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Admin\Resources\VitalSignResource;
use App\Filament\Admin\Resources\VitalSignResource\Api\Requests\CreateVitalSignRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = VitalSignResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create VitalSign
     *
     * @param CreateVitalSignRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateVitalSignRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}
<?php
namespace App\Filament\Admin\Resources\MedicineResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Admin\Resources\MedicineResource;
use App\Filament\Admin\Resources\MedicineResource\Api\Requests\CreateMedicineRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = MedicineResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Medicine
     *
     * @param CreateMedicineRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateMedicineRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}
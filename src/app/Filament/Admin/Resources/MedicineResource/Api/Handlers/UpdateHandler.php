<?php
namespace App\Filament\Admin\Resources\MedicineResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Admin\Resources\MedicineResource;
use App\Filament\Admin\Resources\MedicineResource\Api\Requests\UpdateMedicineRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = MedicineResource::class;

    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update Medicine
     *
     * @param UpdateMedicineRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateMedicineRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}
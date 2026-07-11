<?php
namespace App\Filament\Admin\Resources\VisitResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Admin\Resources\VisitResource;
use App\Filament\Admin\Resources\VisitResource\Api\Requests\UpdateVisitRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = VisitResource::class;

    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update Visit
     *
     * @param UpdateVisitRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateVisitRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}
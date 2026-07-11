<?php
namespace App\Filament\Admin\Resources\VisitResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Admin\Resources\VisitResource;
use App\Filament\Admin\Resources\VisitResource\Api\Requests\CreateVisitRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = VisitResource::class;

    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Visit
     *
     * @param CreateVisitRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateVisitRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}
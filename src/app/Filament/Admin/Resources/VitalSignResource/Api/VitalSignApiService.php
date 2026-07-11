<?php
namespace App\Filament\Admin\Resources\VitalSignResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Admin\Resources\VitalSignResource;
use Illuminate\Routing\Router;


class VitalSignApiService extends ApiService
{
    protected static string | null $resource = VitalSignResource::class;

    public static function handlers() : array
    {
        return [
            Handlers\CreateHandler::class,
            Handlers\UpdateHandler::class,
            Handlers\DeleteHandler::class,
            Handlers\PaginationHandler::class,
            Handlers\DetailHandler::class
        ];

    }
}

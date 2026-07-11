<?php
namespace App\Filament\Admin\Resources\VisitResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Admin\Resources\VisitResource;
use Illuminate\Routing\Router;


class VisitApiService extends ApiService
{
    protected static string | null $resource = VisitResource::class;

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

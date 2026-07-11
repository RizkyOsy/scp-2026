<?php
namespace App\Filament\Admin\Resources\PrescriptionResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Admin\Resources\PrescriptionResource;
use Illuminate\Routing\Router;


class PrescriptionApiService extends ApiService
{
    protected static string | null $resource = PrescriptionResource::class;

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

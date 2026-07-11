<?php
namespace App\Filament\Admin\Resources\MedicineResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Admin\Resources\MedicineResource;
use Illuminate\Routing\Router;


class MedicineApiService extends ApiService
{
    protected static string | null $resource = MedicineResource::class;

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
